<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . "/vendor/bootstrap/highlight.js");
$APPLICATION->SetTitle("Типографика");
?>

<div class="guidline typography">
    <h2 class="title">Заголовки</h2>
    <p class="font-p">Наполняя сайт контентом вы можете использовать на любой странице заголовки разных уровней: от h1 до h6.</p>
    <div class="item">
        <div class="result">
            <h1>H1. Заголовок</h1>
            <h2>H2. Заголовок</h2>
            <h3>H3. Заголовок</h3>
            <h4>H4. Заголовок</h4>
            <h5>H5. Заголовок</h5>
            <h6>H6. Заголовок</h6>
        </div>
        
        <div class="code-wrapper">
            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                <i class="icon-file-copy-line"></i>
            </a>
            <code class="highlight">
                <h1>H1. Заголовок</h1>
                <h2>H2. Заголовок</h2>
                <h3>H3. Заголовок</h3>
                <h4>H4. Заголовок</h4>
                <h5>H5. Заголовок</h5>
                <h6>H6. Заголовок</h6>

                <div class="h1">H1. Заголовок</div>
                <div class="h2">H2. Заголовок</div>
                <div class="h3">H3. Заголовок</div>
                <div class="h4">H4. Заголовок</div>
                <div class="h5">H5. Заголовок</div>
                <div class="h6">H6. Заголовок</div>
            </code>
        </div>
    </div>

    <h2 class="title">Блочные текстовые элементы</h2>
    <p class="font-p">Стили для обычных блочных элементов HTML5.</p>
    <div class="item">
        <div class="result">
            <p class="font-p">Обычный  текст</p>
            <p class="font-p">Тег-выделитель для  <mark>подсветки</mark>  текста.</p>
            <p class="font-p"><s>Зачеркнутый текст</s></p>
            <p class="font-p"><u>Подчеркнутый текст</u></p>
            <p class="font-small">Мелкий текст</p>
            <p class="font-bold-p">Жирный текст</p>
            <p class="font-p"><em>Курсив</em></p>
        </div>
        
        <div class="code-wrapper">
            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                <i class="icon-file-copy-line"></i>
            </a>
            <code class="highlight">
                <p class="font-p">Обычный  текст</p>
                <p class="font-p">Тег-выделитель для  <mark>подсветки</mark>  текста.</p>
                <p class="font-p"><s>Зачеркнутый текст</s></p>
                <p class="font-p"><u>Подчеркнутый текст</u></p>
                <p class="font-small">Мелкий текст</p>
                <p class="font-bold-p">Жирный текст</p>
                <p class="font-p"><em>Курсив</em></p>
            </code>
        </div>
    </div>
    
    <h2 class="title">Цитаты</h2>
    <p class="font-p">Используются если нужно привести цитату в тексте.</p>
    <div class="item">
        <div class="result">
            <blockquote class="blockquote">
                <i class="icon-double-quotes-l"></i>
                <div class="wrap">
                    <p class="font-big">Я собираюсь сделать ему предложение, от которого он не сможет отказаться.</p>
                    <div class="blockquote-footer font-p">Вито Корлеоне.<cite> Фильм «Крестный отец»</cite></div>
                </div>
            </blockquote>
        </div>
        
        <div class="code-wrapper">
            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                <i class="icon-file-copy-line"></i>
            </a>
            <code class="highlight">
                <blockquote class="blockquote">
                    <i class="icon-double-quotes-l"></i>
                    <div class="wrap">
                        <p class="font-big">Я собираюсь сделать ему предложение, от которого он не сможет отказаться.</p>
                        <div class="blockquote-footer font-p">Вито Корлеоне.<cite>Фильм «Крестный отец»</cite></div>
                    </div>
                </blockquote>
            </code>
        </div>
    </div>


    <h2 class="title">Врезки</h2>
    <p class="font-p">Используются для выделения важных моментов в тексте.</p>
    <div class="item">
        <div class="result">
            <p class="lead font-big">Идейные соображения высшего порядка, а также сложившаяся структура организации представляет собой интересный эксперимент проверки направлений прогрессивного развития.</p>
        </div>
        
        <div class="code-wrapper">
            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                <i class="icon-file-copy-line"></i>
            </a>
            <code class="highlight">
                <p class="lead font-big">Идейные соображения высшего порядка, а также сложившаяся структура организации представляет собой интересный эксперимент проверки направлений прогрессивного развития.</p>
            </code>
        </div>
    </div>

    <h2 class="title">Списки</h2>
    <p class="font-p">Используются для упорядочивания текста. По способу оформления бывают маркированными и нумерованными, а по структуре: одноуровневыми и многоуровневыми.</p>
    <h4 class="title">Неупорядоченный список</h4>
    <div class="item">
        <div class="result">
            <ul class="list-dash">
                <li>текст в списке</li>
                <li>текст в списке</li>
                <li>текст в списке</li>
                <ul class="list-circle">
                    <li>текст в списке</li>
                    <li>текст в списке</li>
                </ul>
            </ul>
        </div>
        
        <div class="code-wrapper">
            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                <i class="icon-file-copy-line"></i>
            </a>
            <code class="highlight">
                <ul class="list-dash">
                    <li>текст в списке</li>
                    <li>текст в списке</li>
                    <li>текст в списке</li>
                    <ul class="list-circle">
                        <li>текст в списке</li>
                        <li>текст в списке</li>
                    </ul>
                </ul>
            </code>
        </div>
    </div>

    <h4 class="title">Упорядоченный список</h4>
    <div class="item">
        <div class="result">
            <ol class="list-counter">
                <li>текст в списке</li>
                <li>текст в списке</li>
                <li>текст в списке</li>
                <ol>
                    <li>текст в списке</li>
                    <li>текст в списке</li>
                </ol>
            </ol>
        </div>
        
        <div class="code-wrapper">
            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                <i class="icon-file-copy-line"></i>
            </a>
            <code class="highlight">
                <ol class="list-counter">
                    <li>текст в списке</li>
                    <li>текст в списке</li>
                    <li>текст в списке</li>
                    <ol>
                        <li>текст в списке</li>
                        <li>текст в списке</li>
                    </ol>
                </ol>
            </code>
        </div>
    </div>

    <h4 class="title">Не стилизованный список</h4>
    <div class="item">
        <div class="result">
            <ul class="unstyled">
                <li>текст в списке</li>
                <li>текст в списке</li>
                <li>текст в списке</li>
                <ul class="list-circle">
                    <li>текст в списке</li>
                    <li>текст в списке</li>
                </ul>
            </ul>
        </div>
        
        <div class="code-wrapper">
            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                <i class="icon-file-copy-line"></i>
            </a>
            <code class="highlight">
                <ul class="unstyled">
                    <li>текст в списке</li>
                    <li>текст в списке</li>
                    <li>текст в списке</li>
                    <ul class="list-circle">
                        <li>текст в списке</li>
                        <li>текст в списке</li>
                    </ul>
                </ul>
            </code>
        </div>
    </div>

    <h4 class="title">Список с использованием <span class="color">иконок</span></h4>
    <div class="item">
        <div class="result">
            <ul class="list icons unstyled">
                <li><i class="icon-briefcase-2-line"></i>текст в списке с иконкой</li>
                <li><i class="icon-profile-line"></i>текст в списке</li>
                <li><i class="icon-inbox-archive-line"></i>текст в списке</li>
            </ul>
        </div>
        
        <div class="code-wrapper">
            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                <i class="icon-file-copy-line"></i>
            </a>
            <code class="highlight">
                <ul class="list icons unstyled">
                    <li><i class="icon-briefcase-2-line"></i>текст в списке с иконкой</li>
                    <li><i class="icon-profile-line"></i>текст в списке</li>
                    <li><i class="icon-inbox-archive-line"></i>текст в списке</li>
                </ul>
            </code>
        </div>
    </div>
    
</div>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>