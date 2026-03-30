<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . "/vendor/bootstrap/highlight.js");
$APPLICATION->SetTitle("Элементы");
?>
<div class="guidline elements">
    <h2 class="title">Кнопки</h2>
    <h4 class="title">Типы кнопок</h4>
    <div class="item">
        <div class="result">
            <button type="button" class="btn btn-m btn-primary">Default</button>
            <button type="button" class="btn btn-m btn-outline-secondary">Secondary</button>
            <button type="button" class="btn btn-m btn-success">Succes</button>
            <button type="button" class="btn btn-m btn-danger">Danger</button>
            <button type="button" class="btn btn-m btn-warning">Warning</button>
            <button type="button" class="btn btn-m btn-info">Info</button>
            <button type="button" class="btn btn-m btn-light">Light</button>
            <button type="button" class="btn btn-m btn-dark">Dark</button>
            <button type="button" class="btn btn-m btn-link">Link</button>
        </div>
        
        <div class="code-wrapper">
            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                <i class="icon-file-copy-line"></i>
            </a>
            <code class="highlight">
                <button type="button" class="btn btn-m btn-primary">Default</button>
                <button type="button" class="btn btn-m btn-outline-secondary">Secondary</button>
                <button type="button" class="btn btn-m btn-success">Succes</button>
                <button type="button" class="btn btn-m btn-danger">Danger</button>
                <button type="button" class="btn btn-m btn-warning">Warning</button>
                <button type="button" class="btn btn-m btn-info">Info</button>
                <button type="button" class="btn btn-m btn-light">Light</button>
                <button type="button" class="btn btn-m btn-dark">Dark</button>
                <button type="button" class="btn btn-m btn-link">Link</button>
            </code>
        </div>
    </div>


    <h4 class="title">Размеры кнопок</h4>
    <div class="item">
        <div class="result">
            <button type="button" class="btn btn-primary btn-s">Small size</button>
            <button type="button" class="btn btn-outline-secondary btn-s">Small size</button>
        </div>
        
        <div class="code-wrapper">
            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                <i class="icon-file-copy-line"></i>
            </a>
            <code class="highlight">
                <button type="button" class="btn btn-primary btn-s">Small size</button>
                <button type="button" class="btn btn-outline-secondary btn-s">Small size</button>
            </code>
        </div>
    </div>
    <div class="item">
        <div class="result">
            <button type="button" class="btn btn-primary btn-m">Default size</button>
            <button type="button" class="btn btn-outline-secondary btn-m">Default size</button>
        </div>
        
        <div class="code-wrapper">
            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                <i class="icon-file-copy-line"></i>
            </a>
            <code class="highlight">
                <button type="button" class="btn btn-primary btn-s">Default size</button>
                <button type="button" class="btn btn-outline-secondary btn-s">Default size</button>
            </code>
        </div>
    </div>
    <div class="item">
        <div class="result">
            <button type="button" class="btn btn-primary btn-lg">Large size</button>
            <button type="button" class="btn btn-outline-secondary btn-lg">Large size</button>
        </div>
        
        <div class="code-wrapper">
            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                <i class="icon-file-copy-line"></i>
            </a>
            <code class="highlight">
                <button type="button" class="btn btn-primary btn-lg">Large size</button>
                <button type="button" class="btn btn-outline-secondary btn-lg">Large size</button>
            </code>
        </div>
    </div>

    <h4 class="title">Кнопки с иконками</h4>
    <div class="item">
        <div class="result">
            <button type="button" class="btn btn-primary btn-with-icon btn-s"><i class="icon-shopping-cart-line"></i>В корзину</button>
            <button type="button" class="btn btn-outline-secondary btn-with-icon btn-s"><i class="icon-file-3-line"></i>Скачать в PDF</button>
        </div>
        
        <div class="code-wrapper">
            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                <i class="icon-file-copy-line"></i>
            </a>
            <code class="highlight">
                <button type="button" class="btn btn-primary btn-with-icon btn-s"><i class="icon-shopping-cart-line"></i>В корзину</button>
                <button type="button" class="btn btn-outline-secondary btn-with-icon btn-s"><i class="icon-file-3-line"></i>Скачать в PDF</button>
            </code>
        </div>
    </div>
    <h2 class="title">Уведомления</h2>
    <div class="item">
        <div class="result">
            <div class="alert alert-success" role="alert">
                Уведомление об успешном действии
            </div>
            <div class="alert alert-danger" role="alert">
                Уведомление об ошибке
            </div>
            <div class="alert alert-warning" role="alert">
                Уведомление-предупреждение
            </div>
            <div class="alert alert-info" role="alert">
                Информационное уведомление
            </div>
        </div>
        
        <div class="code-wrapper">
            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                <i class="icon-file-copy-line"></i>
            </a>
            <code class="highlight">
                <div class="alert alert-success" role="alert">
                Уведомление об успешном действии
                </div>
                <div class="alert alert-danger" role="alert">
                    Уведомление об ошибке
                </div>
                <div class="alert alert-warning" role="alert">
                    Уведомление-предупреждение
                </div>
                <div class="alert alert-info" role="alert">
                    Информационное уведомление
                </div>
            </code>
        </div>
    </div>

    <h2 class="title">Тултипы</h2>
    <p>Тултип (от англ. tooltip) — это всплывающая подсказка. Является дополнительным средством обучения пользователя. В примере ниже наведите курсор мыши на ссылку и увидите тултип.</p>
    <div class="item">
        <div class="result">
            Идейные соображения высшего порядка, а также <a href="javascript:void(0);" data-toggle="tooltip" data-placement="top" title="Это всплывающая подсказка, от англ. «tooltip»">сложившаяся структура</a> организации представляет собой интересный эксперимент проверки направлений прогрессивного развития.
        </div>
        
        <div class="code-wrapper">
            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                <i class="icon-file-copy-line"></i>
            </a>
            <code class="highlight">
                Идейные соображения высшего порядка, а также <a href="javascript:void(0);" data-toggle="tooltip" data-placement="top" title="Это всплывающая подсказка, от англ. «tooltip»">сложившаяся структура</a> организации представляет собой интересный эксперимент проверки направлений прогрессивного развития.

                $(function () {
                    $('[data-toggle="tooltip"]').tooltip()
                })

            </code>
        </div>
    </div>

    <h2 class="title">Табы</h2>
    <ul class="nav nav-tabs mb-0" id="guideline-nav" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#example" role="tab" aria-controls="home" aria-selected="true">Пример</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="profile-tab" data-toggle="tab" href="#html" role="tab" aria-controls="profile" aria-selected="false">HTML</a>
        </li>
    </ul>
    <div class="item tab-content">
        <div class="tab-pane fade show active" id="example" role="tabpanel" aria-labelledby="home-tab">
            <div class="result">
                <ul class="nav nav-tabs" id="result-nav" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="link1" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="link2" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" id="link3" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">Contact</a>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                        <div class="code-wrapper">
                            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                                <i class="icon-file-copy-line"></i>
                            </a>
                            <code class="highlight">
                                <ul class="nav nav-tabs" id="result-nav" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="link1" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Home</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="link2" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Profile</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link disabled" id="link3" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">Contact</a>
                                    </li>
                                </ul>
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                        ...
                                    </div>
                                    <div class="tab-pane fade show" id="home" role="tabpanel" aria-labelledby="home-tab">
                                        ...
                                    </div>
                                    <div class="tab-pane fade show" id="home" role="tabpanel" aria-labelledby="home-tab">
                                        ...
                                    </div>
                                </div>
                            </code>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                        <div class="code-wrapper">
                            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                                <i class="icon-file-copy-line"></i>
                            </a>
                            <code class="highlight">
                                <ul class="nav nav-tabs" id="result-nav" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="link1" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Home</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="link2" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Profile</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link disabled" id="link3" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">Contact</a>
                                    </li>
                                </ul>
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                        ...
                                    </div>
                                    <div class="tab-pane fade show" id="home" role="tabpanel" aria-labelledby="home-tab">
                                        ...
                                    </div>
                                    <div class="tab-pane fade show" id="home" role="tabpanel" aria-labelledby="home-tab">
                                        ...
                                    </div>
                                </div>
                            </code>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade show" id="html" role="tabpanel" aria-labelledby="home-tab">
            <div class="code-wrapper">
                <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                    <i class="icon-file-copy-line"></i>
                </a>
                <code class="highlight">
                    <ul class="nav nav-tabs" id="result-nav" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="link1" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="link2" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Profile</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link disabled" id="link3" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">Contact</a>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            ...
                        </div>
                        <div class="tab-pane fade show" id="home" role="tabpanel" aria-labelledby="home-tab">
                            ...
                        </div>
                        <div class="tab-pane fade show" id="home" role="tabpanel" aria-labelledby="home-tab">
                            ...
                        </div>
                    </div>
                </code>
            </div>
        </div>
    </div>

    <h2 class="title">Аккордеон</h2>
    <div class="item">
        <div class="result">
            <div class="accordeon-head accordeon">
                <a href="javascript:void(0);"><span class="text font-element-title-big">Разворачиваемая панель #1</span><i class="icon-arrow-down-s-line icon-2"></i></a>
                <div class="accordeon-body sub">
                    <div class="font-p">
                        Идейные соображения высшего порядка, а также сложившаяся структура организации представляет собой интересный эксперимент проверки направлений прогрессивного развития.
                    </div>
                </div>
            </div>
            <div class="accordeon-head accordeon">
                <a href="javascript:void(0);"><span class="text font-element-title-big">Разворачиваемая панель #2</span><i class="icon-arrow-down-s-line icon-2"></i></a>
                <div class="accordeon-body sub">
                    <div class="font-p">
                        Идейные соображения высшего порядка, а также сложившаяся структура организации представляет собой интересный эксперимент проверки направлений прогрессивного развития.
                    </div>
                </div>
            </div>
            <div class="accordeon-head accordeon">
                <a href="javascript:void(0);"><span class="text font-element-title-big">Разворачиваемая панель #2</span><i class="icon-arrow-down-s-line icon-2"></i></a>
                <div class="accordeon-body sub">
                    <div class="font-p">
                        Идейные соображения высшего порядка, а также сложившаяся структура организации представляет собой интересный эксперимент проверки направлений прогрессивного развития.
                    </div>
                </div>
            </div>
        </div>
        
        <div class="code-wrapper">
            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                <i class="icon-file-copy-line"></i>
            </a>
            <code class="highlight">
                <div class="accordeon-head accordeon">
                    <a href="javascript:void(0);"><span class="text font-element-title-big">Разворачиваемая панель #1</span><i class="icon-arrow-down-s-line icon-2"></i></a>
                    <div class="accordeon-body sub">
                        <div class="font-p">
                            Идейные соображения высшего порядка, а также сложившаяся структура организации представляет собой интересный эксперимент проверки направлений прогрессивного развития.
                        </div>
                    </div>
                </div>
                <div class="accordeon-head accordeon">
                    <a href="javascript:void(0);"><span class="text font-element-title-big">Разворачиваемая панель #2</span><i class="icon-arrow-down-s-line icon-2"></i></a>
                    <div class="accordeon-body sub">
                        <div class="font-p">
                            Идейные соображения высшего порядка, а также сложившаяся структура организации представляет собой интересный эксперимент проверки направлений прогрессивного развития.
                        </div>
                    </div>
                </div>
                <div class="accordeon-head accordeon">
                    <a href="javascript:void(0);"><span class="text font-element-title-big">Разворачиваемая панель #2</span><i class="icon-arrow-down-s-line icon-2"></i></a>
                    <div class="accordeon-body sub">
                        <div class="font-p">
                            Идейные соображения высшего порядка, а также сложившаяся структура организации представляет собой интересный эксперимент проверки направлений прогрессивного развития.
                        </div>
                    </div>
                </div>

                $(document).ready(function(){
                    $("body").on('click', '.accordeon-head > a', function () {
                        $(this).parent().find(".accordeon-body").toggleClass('active');
                        $(this).parent().toggleClass('opened');
                    });
                });
            </code>
        </div>
    </div>

    <h2 class="title">Формы</h2>
    <div class="item">
        <div class="result">
            <!-- Text input -->
            <div class="form-group">
                <input class="form-control" type="text" id="text-input" value="Текстовое поле">
            </div>
            <!-- Search input -->
            <div class="form-group">
                <input class="form-control" type="search" id="search-input" value="Поиск">
            </div>
            <!-- Email input -->
            <div class="form-group">
                <input class="form-control" type="email" id="email-input" value="mail@site.ru">
            </div>
            <!-- Password Input -->
            <div class="form-group">
                <input class="form-control" type="password" id="pass-input" value="31241251">
            </div>
            <!-- Phone Input -->
            <div class="form-group">
                <input class="form-control" type="tel" id="tel-input" value="1-(770)-334-2518">
            </div>
            <!-- Textarea -->
            <div class="form-group">
                <textarea class="form-control" id="textarea-input" rows="5">Текстовая область</textarea>
            </div>
            <!-- Counter Input -->
            <div class="form-group">
                <div class="counter" data-entity="quantity-block">
                    <div class="counter-wrapper">
                        <div class="input">
                            <input id="bx_117848907_282_quantity" maxlength="8" type="number" name="quantity" value="99" class="count">
                        </div>
                        <div class="spinner-arrows-container">
                            <span id="bx_117848907_282_quant_up" class="plus arrow-up">
                                <i class="icon icon-arrow-drop-up-fill"></i>
                            </span>
                            <span class="minus arrow-down product-item-amount-field-btn-disabled" id="bx_117848907_282_quant_down">
                                <i class="icon icon-arrow-drop-down-fill"></i>
                            </span>
                        </div>
                    </div>
                </div>    
            </div>
            <!-- Number input -->
            <div class="form-group">
                <input class="form-control" type="number" id="number-input" value="99">
            </div>
            <!-- Select -->
            <div class="form-group">
                <select class="form-control custom-select" id="select-input">
                    <option>Выпадающий список</option>
                    <option>Option item 1</option>
                    <option>Option item 2</option>
                    <option>Option item 3</option>
                </select>
            </div>
            <!-- File input -->
            <div class="form-group">
                <div class="custom-file">
                    <input class="custom-file-input" type="file" id="file-input">
                    <label class="custom-file-label" for="file-input">Загрузка файла...</label>
                </div>
            </div>
        </div>
        
        <div class="code-wrapper">
            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                <i class="icon-file-copy-line"></i>
            </a>
            <code class="highlight">
                <!-- Text input -->
                <div class="form-group">
                    <input class="form-control" type="text" id="text-input" value="Текстовое поле">
                </div>
                <!-- Search input -->
                <div class="form-group">
                    <input class="form-control" type="search" id="search-input" value="Поиск">
                </div>
                <!-- Email input -->
                <div class="form-group">
                    <input class="form-control" type="email" id="email-input" value="mail@site.ru">
                </div>
                <!-- Password Input -->
                <div class="form-group">
                    <input class="form-control" type="password" id="pass-input" value="31241251">
                </div>
                <!-- Phone Input -->
                <div class="form-group">
                    <input class="form-control" type="tel" id="tel-input" value="1-(770)-334-2518">
                </div>
                <!-- Textarea -->
                <div class="form-group">
                    <textarea class="form-control" id="textarea-input" rows="5">Текстовая область</textarea>
                </div>
                <!-- Counter Input -->
                <div class="form-group">
                    <div class="counter" data-entity="quantity-block">
                        <div class="counter-wrapper">
                            <div class="input">
                                <input id="bx_117848907_282_quantity" maxlength="8" type="number" name="quantity" value="99" class="count">
                            </div>
                            <div class="spinner-arrows-container">
                                <span id="bx_117848907_282_quant_up" class="plus arrow-up">
                                    <i class="icon icon-arrow-drop-up-fill"></i>
                                </span>
                                <span class="minus arrow-down product-item-amount-field-btn-disabled" id="bx_117848907_282_quant_down">
                                    <i class="icon icon-arrow-drop-down-fill"></i>
                                </span>
                            </div>
                        </div>
                    </div>    
                </div>
                <!-- Number input -->
                <div class="form-group">
                    <input class="form-control" type="number" id="number-input" value="99">
                </div>
                <!-- Select -->
                <div class="form-group">
                    <select class="form-control custom-select" id="select-input">
                        <option>Выпадающий список</option>
                        <option>Option item 1</option>
                        <option>Option item 2</option>
                        <option>Option item 3</option>
                    </select>
                </div>
                <!-- File input -->
                <div class="form-group">
                    <div class="custom-file">
                        <input class="custom-file-input" type="file" id="file-input">
                        <label class="custom-file-label" for="file-input">Загрузка файла...</label>
                    </div>
                </div>
            </code>
        </div>
    </div>

    <h2 class="title">Алтернативные формы</h2>
    <div class="item">
        <div class="result">
           <div class="form-group light first-child">                      
                <input type="text" class="text-type form-control required" data-sid="name" name="form_text_29" value="">                                        
                <label>Ваше имя<span class="danger-color">*</span></label>
                <span class="error-label">
                    Заполните это поле 
                </span>
            </div>

            <div class="form-group light dropdown-selector dropdown-selector-border">
                <div class="bootstrap-select" style="width: 100%;">
                    <select data-role="rate-offer-select" class="form-select" tabindex="-98">
                        <option title="Выпадающий список">Выпадающий список</option>   
                        <option title="Выпадающий список2">Выпадающий список2</option>   
                        <option title="Выпадающий список3">Выпадающий список3</option>               
                    </select>
                </div>
            </div>
        </div>
        
        <div class="code-wrapper">
            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                <i class="icon-file-copy-line"></i>
            </a>
            <code class="highlight">
                <div class="form-group light first-child">                      
                    <input type="text" class="text-type form-control required" data-sid="name" name="form_text_29" value="">                                        
                    <label>Ваше имя<span class="danger-color">*</span></label>
                    <span class="error-label">
                        Заполните это поле 
                    </span>
                </div>

                <div class="form-group light dropdown-selector dropdown-selector-border">
                    <div class="bootstrap-select" style="width: 100%;">
                        <select data-role="rate-offer-select" class="form-select" tabindex="-98">
                            <option title="Выпадающий список">Выпадающий список</option>   
                            <option title="Выпадающий список2">Выпадающий список2</option>   
                            <option title="Выпадающий список3">Выпадающий список3</option>               
                        </select>
                    </div>
                </div>

            </code>
        </div>
    </div>

    <h2 class="title">Чекбоксы / Радиокнопки / Переключатели</h2>
    <div class="item">
        <div class="result">
            <form>
                <div class="mb-3 form-check pl-0">
                    <div class="custom-checkbox reversed">
                        <input type="checkbox" value="Y" class="custom-control-input" id="checkbox-1">
                        <label class="custom-control-label" for="checkbox-1">Unchecked</label>
                    </div>  
                </div>
                <div class="mb-3 form-check pl-0">
                    <div class="custom-checkbox reversed">
                        <input type="checkbox" value="Y" class="custom-control-input" id="checkbox-2" checked>
                        <label class="custom-control-label" for="checkbox-2">Checked</label>
                    </div>  
                </div>
                <div class="mb-3 form-check pl-0">
                    <div class="custom-checkbox reversed">
                        <input type="checkbox" value="Y" class="custom-control-input" id="checkbox-3" disabled>
                        <label class="custom-control-label" for="checkbox-3">Disabled</label>
                    </div>  
                </div>
                <div class="mb-3 form-check pl-0">
                    <div class="custom-checkbox reversed">
                        <input type="checkbox" value="Y" class="custom-control-input" id="checkbox-3" disabled checked>
                        <label class="custom-control-label" for="checkbox-3">Blocked</label>
                    </div>  
                </div>

                <div class="form-check custom-radio">
                    <input class="form-check-input" type="radio" name="radio-checkbox-1" id="radio-checkbox-1" value="217">
                    <label class="form-check-label" for="radio-checkbox-1">
                        
                            <span class="name font-p">Unchecked</span>
                        
                    </label>

                    <input class="form-check-input" type="radio" name="radio-checkbox-1" id="radio-checkbox-2" value="217" checked>
                    <label class="form-check-label" for="radio-checkbox-2">
                        
                            <span class="name font-p">Checked</span>
                        
                    </label>

                    <input class="form-check-input" type="radio" name="radio-checkbox-1" id="radio-checkbox-3" value="217" disabled>
                    <label class="form-check-label" for="radio-checkbox-3">
                       
                            <span class="name font-p">Disabled</span>
                        
                    </label>
                    
                    <input class="form-check-input" type="radio" name="radio-checkbox-1" id="radio-checkbox-4" value="217" disabled>
                    <label class="form-check-label" for="radio-checkbox-4">
                        
                            <span class="name font-p">Blocked</span>
                        
                    </label>
                </div>
                <div class="form-group form-check toogle-check mt-0">
                    <input class="form-check-input" id="toggle1" required="required" type="checkbox" value="N">
                    <label class="form-check-label" for="toggle1">Disabled</label>
                </div>
            </form>                                       
        </div>
        
        <div class="code-wrapper">
            <a href="javascript:void(0)" class="btn-clipboard btn btn-outline-secondary">
                <i class="icon-file-copy-line"></i>
            </a>
            <code class="highlight">
                <form>
                    <div class="mb-3 form-check pl-0">
                        <div class="custom-checkbox reversed">
                            <input type="checkbox" value="Y" class="custom-control-input" id="checkbox-1">
                            <label class="custom-control-label" for="checkbox-1">Unchecked</label>
                        </div>  
                    </div>
                    <div class="mb-3 form-check pl-0">
                        <div class="custom-checkbox reversed">
                            <input type="checkbox" value="Y" class="custom-control-input" id="checkbox-2" checked>
                            <label class="custom-control-label" for="checkbox-2">Checked</label>
                        </div>  
                    </div>
                    <div class="mb-3 form-check pl-0">
                        <div class="custom-checkbox reversed">
                            <input type="checkbox" value="Y" class="custom-control-input" id="checkbox-3" disabled>
                            <label class="custom-control-label" for="checkbox-3">Disabled</label>
                        </div>  
                    </div>
                    <div class="mb-3 form-check pl-0">
                        <div class="custom-checkbox reversed">
                            <input type="checkbox" value="Y" class="custom-control-input" id="checkbox-3" disabled checked>
                            <label class="custom-control-label" for="checkbox-3">Blocked</label>
                        </div>  
                    </div>

                    <div class="form-check custom-radio">
                        <input class="form-check-input" type="radio" name="radio-checkbox-1" id="radio-checkbox-1" value="217">
                        <label class="form-check-label" for="radio-checkbox-1">
                            
                                <span class="name font-p">Unchecked</span>
                            
                        </label>

                        <input class="form-check-input" type="radio" name="radio-checkbox-1" id="radio-checkbox-2" value="217" checked>
                        <label class="form-check-label" for="radio-checkbox-2">
                            
                                <span class="name font-p">Checked</span>
                            
                        </label>

                        <input class="form-check-input" type="radio" name="radio-checkbox-1" id="radio-checkbox-3" value="217" disabled>
                        <label class="form-check-label" for="radio-checkbox-3">
                            
                                <span class="name font-p">Disabled</span>
                            
                        </label>
                        
                        <input class="form-check-input" type="radio" name="radio-checkbox-1" id="radio-checkbox-4" value="217" disabled>
                        <label class="form-check-label" for="radio-checkbox-4">
                            
                                <span class="name font-p">Blocked</span>
                            
                        </label>
                    </div>
                    <div class="form-group form-check toogle-check mt-0">
                        <input class="form-check-input" id="toggle1" required="required" type="checkbox" value="N">
                        <label class="form-check-label" for="toggle1">Disabled</label>
                    </div>
                </form> 
            </code>
        </div>
    </div>
</div>
<script>
    $(function () {
      $('[data-toggle="tooltip"]').tooltip()
    })
    $(document).ready(function(){
        $("body").on('click', '.accordeon-head>a', function () {
            $(this).parent().find(".accordeon-body").toggleClass('active');
            $(this).parent().toggleClass('opened');
        });
    });
</script>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>