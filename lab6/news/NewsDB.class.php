<?php

declare(strict_types=1);

require_once __DIR__ . '/INewsDB.class.php';

/**
 * Класс для работы с новостной лентой на PDO и SQLite.
 * Первичное создание базы данных выполняется в транзакции.
 */
class NewsDB implements INewsDB, IteratorAggregate
{
    /** Имя файла базы данных */
    public const DB_NAME = 'news.db';

    /** Имя RSS-файла */
    public const RSS_NAME = 'rss.xml';

    /** Заголовок RSS-ленты */
    public const RSS_TITLE = 'Последние новости';

    /** Ссылка на страницу новостной ленты */
    public const RSS_LINK = 'http://zthxoi1.xsph.ru/lab6/news/news.php';

    /** @var PDO|null Подключение к базе данных */
    private ?PDO $_db = null;

    /** @var array<int, string> Список категорий новостей (id => name) */
    private array $items = [];

    /**
     * Конструктор: открывает базу данных и при необходимости
     * создаёт таблицы и заполняет категории в одной транзакции.
     */
    public function __construct()
    {
        $dbPath = __DIR__ . '/' . self::DB_NAME;

        // Файл может существовать после неудачного создания БД, но иметь размер 0.
        // В таком случае нужно повторить создание базы данных.
        $isNew = !file_exists($dbPath) || filesize($dbPath) === 0;

        try {
            $this->_db = new PDO('sqlite:' . $dbPath);
            $this->_db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            if ($isNew) {
                try {
                    // Начинаем транзакцию перед созданием таблиц и заполнением category.
                    $this->_db->beginTransaction();

                    $sqlCreateMsgs = "
                        CREATE TABLE msgs(
                            id INTEGER PRIMARY KEY AUTOINCREMENT,
                            title TEXT,
                            category INTEGER,
                            description TEXT,
                            source TEXT,
                            datetime INTEGER
                        )
                    ";

                    $sqlCreateCategory = "
                        CREATE TABLE category(
                            id INTEGER,
                            name TEXT
                        )
                    ";

                    $sqlInsertCategory = "
                        INSERT INTO category(id, name)
                        SELECT 1 as id, 'Политика' as name
                        UNION SELECT 2 as id, 'Культура' as name
                        UNION SELECT 3 as id, 'Спорт' as name
                    ";

                    $this->_db->exec($sqlCreateMsgs);
                    $this->_db->exec($sqlCreateCategory);
                    $this->_db->exec($sqlInsertCategory);

                    // Все операции создания БД прошли успешно — фиксируем транзакцию.
                    $this->_db->commit();
                } catch (PDOException $e) {
                    // При любой ошибке отменяем все изменения транзакции.
                    if ($this->_db !== null && $this->_db->inTransaction()) {
                        $this->_db->rollBack();
                    }

                    $this->logPdoError($e);
                    echo '<p class="error">Невозможно создать базу данных.</p>';
                    $this->_db = null;
                    return;
                }
            }

            $this->getCategories();
            if ($isNew) {
                $this->createRss();
            }
        } catch (PDOException $e) {
            $this->logPdoError($e);
            echo '<p class="error">Невозможно создать или открыть базу данных.</p>';
        }
    }

    /**
     * Деструктор: закрывает соединение с базой данных.
     */
    public function __destruct()
    {
        // В PDO нет метода close(); соединение закрывается при освобождении объекта.
        $this->_db = null;
    }

    /**
     * Записывает сведения об ошибке PDO в системный журнал.
     * Используются errorCode() и errorInfo() объекта PDO.
     */
    private function logPdoError(PDOException $exception): void
    {
        if ($this->_db !== null) {
            $errorCode = $this->_db->errorCode();
            $errorInfo = $this->_db->errorInfo();
        } else {
            $errorCode = (string) $exception->getCode();
            $errorInfo = $exception->errorInfo ?? [];
        }

        error_log(
            'PDOException. Код ошибки: ' . $errorCode . '; информация: ' .
            json_encode($errorInfo, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) .
            '; сообщение: ' . $exception->getMessage()
        );
    }

    /**
     * Загружает категории из таблицы category в свойство $items.
     */
    private function getCategories(): void
    {
        if ($this->_db === null) {
            return;
        }

        $sql = 'SELECT id, name FROM category';
        $result = $this->_db->query($sql);

        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $this->items[(int) $row['id']] = (string) $row['name'];
        }

        $result->closeCursor();
    }

    /**
     * Возвращает итератор по списку категорий.
     */
    public function getIterator(): ArrayIterator
    {
        return new ArrayIterator($this->items);
    }

    /**
     * Возвращает подключение PDO для классов-наследников.
     */
    protected function getDb(): ?PDO
    {
        return $this->_db;
    }

    /** Очищает строковые данные. */
    public function clearStr(string $data): string
    {
        return trim(strip_tags($data));
    }

    /** Приводит значение к неотрицательному целому числу. */
    public function clearInt($data): int
    {
        return abs((int) $data);
    }

    /**
     * Добавляет новость и сразу обновляет RSS.
     */
    public function saveNews($title, $category, $description, $source): bool
    {
        if ($this->_db === null) {
            return false;
        }

        try {
            $quotedTitle = $this->_db->quote((string) $title);
            $categoryId = (int) $category;
            $quotedDescription = $this->_db->quote((string) $description);
            $quotedSource = $this->_db->quote((string) $source);
            $datetime = time();

            if ($quotedTitle === false || $quotedDescription === false || $quotedSource === false) {
                return false;
            }

            $sql = "INSERT INTO msgs (title, category, description, source, datetime)
                    VALUES ($quotedTitle, $categoryId, $quotedDescription, $quotedSource, $datetime)";

            $result = $this->_db->exec($sql);

            if ($result === false) {
                return false;
            }

            $this->createRss();
            return true;
        } catch (PDOException $e) {
            $this->logPdoError($e);
            return false;
        }
    }

    /**
     * Выбирает все новости в обратном порядке.
     *
     * @return array|false
     */
    public function getNews(): array|false
    {
        if ($this->_db === null) {
            return false;
        }

        try {
            $sql = "SELECT msgs.id as id, title, category.name as category,
                           description, source, datetime
                    FROM msgs, category
                    WHERE category.id = msgs.category
                    ORDER BY msgs.id DESC";

            $result = $this->_db->query($sql);
            $items = [];

            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                $items[] = $row;
            }

            $result->closeCursor();
            return $items;
        } catch (PDOException $e) {
            $this->logPdoError($e);
            return false;
        }
    }

    /**
     * Удаляет новость по идентификатору и сразу обновляет RSS.
     */
    public function deleteNews($id): bool
    {
        if ($this->_db === null) {
            return false;
        }

        try {
            $sql = 'DELETE FROM msgs WHERE id = ' . (int) $id;
            $deletedRows = $this->_db->exec($sql);

            if ($deletedRows === false || $deletedRows === 0) {
                return false;
            }

            $this->createRss();
            return true;
        } catch (PDOException $e) {
            $this->logPdoError($e);
            return false;
        }
    }

    /**
     * Формирует и сохраняет RSS-файл с новостями с помощью DOMDocument.
     */
    public function createRss(): void
    {
        $lenta = $this->getNews();
        if (!is_array($lenta)) {
            return;
        }

        $dom = new DOMDocument('1.0', 'utf-8');
        $dom->formatOutput = true;
        $dom->preserveWhiteSpace = false;

        $rss = $dom->createElement('rss');
        $dom->appendChild($rss);

        $version = $dom->createAttribute('version');
        $version->value = '2.0';
        $rss->appendChild($version);

        $channel = $dom->createElement('channel');
        $rss->appendChild($channel);

        $channelTitle = $dom->createElement('title');
        $channelTitle->appendChild($dom->createTextNode(self::RSS_TITLE));
        $channel->appendChild($channelTitle);

        $channelLink = $dom->createElement('link');
        $channelLink->appendChild($dom->createTextNode(self::RSS_LINK));
        $channel->appendChild($channelLink);

        foreach ($lenta as $newsItem) {
            $item = $dom->createElement('item');

            $title = $dom->createElement('title');
            $title->appendChild($dom->createTextNode((string) $newsItem['title']));
            $item->appendChild($title);

            $link = $dom->createElement('link');
            $link->appendChild($dom->createTextNode(
                self::RSS_LINK . '#news-' . (int) $newsItem['id']
            ));
            $item->appendChild($link);

            $description = $dom->createElement('description');
            $description->appendChild($dom->createCDATASection((string) $newsItem['description']));
            $item->appendChild($description);

            $pubDate = $dom->createElement('pubDate');
            $pubDate->appendChild($dom->createTextNode(
                date(DATE_RSS, (int) $newsItem['datetime'])
            ));
            $item->appendChild($pubDate);

            $category = $dom->createElement('category');
            $category->appendChild($dom->createTextNode((string) $newsItem['category']));
            $item->appendChild($category);

            $channel->appendChild($item);
        }

        $dom->save(__DIR__ . '/' . self::RSS_NAME);
    }
}
