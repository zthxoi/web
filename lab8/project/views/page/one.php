<h1><?= htmlspecialchars((string) $h1, ENT_QUOTES, 'UTF-8') ?></h1>

<div id="content">
    <p><?= nl2br(htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8')) ?></p>
</div>

<figure class="resource-figure">
    <img
        src="/lab8/project/webroot/images/mvc-resource.svg"
        alt="Схема MVC: модель, представление и контроллер"
        width="640"
        height="240"
    >
    <figcaption>Изображение загружается как статический ресурс из папки project/webroot/.</figcaption>
</figure>
