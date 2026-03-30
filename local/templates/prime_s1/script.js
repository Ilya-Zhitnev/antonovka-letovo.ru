window.CPrime = {
    carouselResponsiveSettings: {},
    
    obSelectOptions: {
        width: '100%'
    },
    
    isMobile: function() {
        var check = false;
        (function(a){if(/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i.test(a)||/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(a.substr(0,4))) check = true;})(navigator.userAgent||navigator.vendor||window.opera);
        return check;
    },
    
    
    initEvents: function () {
        
        var bTouch = !!('ontouchstart' in window);
        $.fn.selectpicker.Constructor.BootstrapVersion = '4';

        $('.scrollbar-inner').scrollbar({
            scrollx: false
        });
        $('.form-select').selectpicker(this.obSelectOptions);
        $('[data-mask="phone"]').mask(window.arOptions['phone_mask']);
        
        $("body").on('click', '[data-dropdown-links]', function (event) {
            event.preventDefault();

            if ($(this).hasClass('open'))
            {
                $('[data-dropdown-links-id="'+$(this).data('dropdown-links')+'"]').removeClass('open');
                $(this).removeClass('open').parent().removeClass('open');
            }
            else
            {
                $('[data-dropdown-links-id]').removeClass('open');
                $('[data-dropdown-links]').removeClass('open');
                $('[data-dropdown-links-id="'+$(this).data('dropdown-links')+'"]').addClass('open');
                $(this).addClass('open').parent().addClass('open');
            }
            return false;
        });
        
        $("body").on('click', '[data-header-search-btn]', function (event) {
            event.preventDefault();
            $(".search-header .search-fast-result > .scrollbar-inner > .scroll-content").empty();
            $(".search-header").addClass('open');
            return false;
        });  
        
        $("body").on('click', '[data-header-search-close-btn]', function (event) {
            event.preventDefault();
            $(".search-header").removeClass('open');
            $(".search-header").find("input[type=search]").val("");
            return false;
        });  
        
        $("body").on('click', '[data-main-menu-btn]', function (event) {
            event.preventDefault();
            $('.popup').jqmHide();
            $('body').addClass('overflow');
            jqmPopup('full-main-menu', 'include/ajax/full_main_menu.php?r=' + window.location.pathname + '&clear_cache=' + (window.location.href.indexOf('clear_cache=Y') !== -1 ? 'Y' : 'N'), true);
            return false;
        });

        $("body").on('click', '[data-mobile-menu-btn]', function (event) {
            event.preventDefault();
            $('.header-mobile-content').addClass('open');
            $('body').addClass('overflow');
        });

        $("body").on('click', '[data-mobile-menu-btn-close]', function (event) {
            event.preventDefault();
            $('.header-mobile-content').removeClass('open');
            $('body').removeClass('overflow');
            $('.menu-contacts').css('display', 'block');
        });
        
        $("body").on('click', '.sidebar-menu li.has-sub > a', function (event) {
            
            if ($(this).parent().siblings().hasClass('open')) {
                $(this).parent().siblings('.open').addClass('color');
            }

            
            if (!$(this).parent().hasClass('open'))
            {
                event.preventDefault();
                $(this).parents('.sidebar-menu').find('> li').removeClass('open');
                $(this).parent().addClass('open');
                return false;
            }
            else
            {
                if ($(this).attr('data-onclick') !== undefined)
                {
                    event.preventDefault();
                    let handler = new Function($(this).attr('data-onclick'));
                    handler();
                    return false;
                }
            }
            

            
        });
        
        $("body").on('click', '.sidebar-menu-catalog > .title', function () {
            if ($(this).parent().hasClass('open')) {
                $(this).parent().removeClass('open');
                $.cookie('b_sidebar_menu_catalog_open', 'N', {'path': '/'});
            } else {
                $(this).parent().addClass('open');
                $.cookie('b_sidebar_menu_catalog_open', 'Y', {'path': '/'});
            }
        });
        
        $("body").on('click', '.filter-aside-container > .title', function () {
            if ($(this).parent().hasClass('open')) {
                $(this).parent().removeClass('open');
                $.cookie('b_filter_catalog_open', 'N', {'path': '/'});
            } else {
                $(this).parent().addClass('open');
                $.cookie('b_filter_catalog_open', 'Y', {'path': '/'});
            }
        });
        
        
        $("body").on('click', '.filter-mobile-btn', function () {
            $("body").toggleClass('filter-mobile-open');
        });
        
        $("body").on('click', '.filter-horizontal-btn', function (event) {
            event.preventDefault();
            if ($(this).hasClass('active')) {
                $(".filter-container-horizontal").removeClass('active');
                $(this).removeClass('active');
            } else {
                $(".filter-container-horizontal").addClass('active');
                $(this).addClass('active');
            }
            
            return false;
        });
        
        $("body").on('click', '.accordeon-head > .accordeon-title', function (event) {
            event.preventDefault();
            $(this).parent().toggleClass('open');
            return false;
        });
        
        $("body").on('click', '[data-open-block]', function (event) {
            event.preventDefault();
            var el = $(this).parent().find($(this).data('open-block'));
            
            if (el.length > 0) {
                if (el.hasClass('open')) {
                    if ($(this).data('close-label') !== undefined && $(this).data('close-label') != "")
                    {
                        $(this).find('.text').text($(this).data('close-label'));
                    }
                    
                    el.removeClass('open');
                    $(this).removeClass('opened');
                } else {
                    if ($(this).data('open-label') !== undefined && $(this).data('open-label') != "")
                    {
                        $(this).find('.text').text($(this).data('open-label'));
                    }
                    
                    el.addClass('open');
                    $(this).addClass('opened');
                }
            }
            return false;
        });
        
        $("body").on('click', '[data-role="add-to-cart"]', function (event) {
            event.preventDefault();
            var itemId = parseInt($(this).data('item-id')), itemQty = parseInt($(this).data('item-qty')), btn = $(this);
            if (!!itemId) {
                btn.addClass('loading');
                
                $.ajax({
                    url: BX.message('SITE_DIR') + 'include/components/to_basket.php',
                    data: {
                        id: itemId,
                        qty: !!itemQty ? itemQty : 1
                    },
                    success: function (data) {
                        btn.removeClass('loading to-cart').addClass('in-cart').find('span').text(btn.data('click-label'));
                        BX.onCustomEvent('OnBasketChange');
                    }
                });
            }
            return false;
        });
        
        $("body").on('change click', '[data-role="rate-offer-select"]', function (event) {
            var item = $(this).closest('[data-role="item"]'), price = "", oldPrice = "", economy = "";

            if ($(this).get(0).tagName.toLowerCase() == 'input' || $(this).get(0).tagName.toLowerCase() == 'select') {
                item.find('[data-role="add-to-cart"]').attr('data-item-id', $(this).val());
                if ($(this).get(0).tagName.toLowerCase() == 'select')
                {
                    var selected = $(this).find("option:selected");
                    price = selected.data('price');
                    oldPrice = selected.data('old-price');
                    economy = selected.data('economy');
                }
            } else {
                var id = parseInt($(this).data('item-id'));
                price = $(this).data('price');
                oldPrice = $(this).data('old-price');
                economy = $(this).data('economy');
                
                item.find('[data-role="add-to-cart"]').attr('data-item-id', id);
            }
            
            item.find('[data-role="base-price"]').text(price);
            item.find('[data-role="old-price"]').text(oldPrice);
            item.find('[data-role="economy"]').text(economy);
        });
        
        
        
        //jqmPopup('full-main-menu', 'include/ajax/full_main_menu.php?r=' + window.location.pathname + '&clear_cache=' + (window.location.href.indexOf('clear_cache=Y') !== -1 ? 'Y' : 'N'), true);
        
        $(document).click(function(event) {
            if ($(event.target).closest("[data-dropdown-links-id]").length) return;
            if ($(event.target).closest('[data-role="sort-dropdown"]').length) return;
            if ($(event.target).closest(".search-header").length) return;
            if ($(event.target).closest(".search-fast-result").length) return;
            if ($(event.target).closest(".search-line").length) return;
            if ($(event.target).closest(".filter-container-horizontal").length) return;
            if ($(event.target).closest(".auth-popup").length) return;
            
            
            $("[data-dropdown-links-id], [data-dropdown-links], .search-header, [data-role='sort-dropdown'], .auth-popup").removeClass("open");
            $(".search-fast-result > .scrollbar-inner > .scroll-content").empty();
            $("[data-dropdown-links]").parent().removeClass("open");
            $(".filter-container-horizontal, .filter-horizontal-btn").removeClass('active');

            event.stopPropagation();
        });
        
        $("body").on('click', '[data-role="sort-dropdown"] [data-role="sort-dropdown-title"]', function () {
            $(this).parents('[data-role="sort-dropdown"]').toggleClass('open');
        });
        
        $("body").on('click', '[data-role="sort-dropdown"] [data-role="sort-dropdown-item"]', function (event) {
            if ($(this).data('value') !== undefined)
            {
                $(this).parents('[data-role="sort-dropdown"]').removeClass('open').find('[data-role="sort-dropdown-title"] span').text($(this).data('value'));
            }
        });
        
        
        $("body").on('click', '[data-role="catalog-copy-link"]', function () {
            if ($(this).hasClass('success-copy'))
            {
                $(this).find('span').text($(this).data('default-label'));
                $(".copy-link-container").removeClass('open');
                $(this).removeClass('success-copy');
            }
            else
            {
                $(this).find('span').text($(this).data('open-label'));
                $(".copy-link-container").addClass('open').find('input').focus().select();
                $(this).addClass('success-copy');
            }
        });
        
        $(document).click(function(event) {
            if ($(event.target).closest(".copy-link-container").length) return;
            if ($(event.target).closest('[data-role="catalog-copy-link"]').length) return;
            
            $(".copy-link-container").removeClass('open');
            $('[data-role="catalog-copy-link"]').removeClass('success-copy').find('span').text($('[data-role="catalog-copy-link"]').data('default-label'));
        });
        
        $("body").on('keyup', '.form-group .form-control', function () {
            if ($(this).val().length > 0) {
                $(this).addClass('filled');
            } else {
                $(this).removeClass('filled');
            }
        });
        
        $("body").on('submit', 'form.needs-validation', function (event) {
            var form = $(this).get(0);
            if (form.checkValidity() === false) {
                event.preventDefault();
                event.stopPropagation();
            }
            $(this).addClass('was-validated');
        });
        
        new ClipboardJS('.btn-clipboard');
        
        $(".sidebar-menu li.has-sub > a").each(function () {
            if ($(this).attr('onclick') !== undefined) {
                $(this).attr('data-onclick', $(this).attr('onclick'));
                $(this).removeAttr('onclick');
            }
        });
        
        if ($(".header-fixed").length > 0) {
            $(window).scroll(function() {
                if ($(window).scrollTop() > 100) {
                    $(".header-fixed").addClass('open-header');
                } else {
                    $(".header-fixed").removeClass('open-header');
                }
            });
        }

        var headerMobile = $('.header-mobile'),
            scrollPrev = 0;

        $(window).scroll(function () {
            var scrolled = $(window).scrollTop();

            if (scrolled > 72 && scrolled > scrollPrev) {
                headerMobile.removeClass('up');
            } else if (scrolled < 73) {
                headerMobile.removeClass('up');
            } else {
                headerMobile.addClass('up');
            }
            scrollPrev = scrolled;
        });

        if ($(".header").hasClass("header-fixed")) {
            $(".sidebar-right > div:last-child").css('top', '72px');
            $(".sidebar-left > div:last-child").css('top', '72px');
            $(".item-card .consultation-tizer ").css('top', '72px');
            $('.projects-element .consultation-tizer').css('top', '72px');
            $('.order-form .bx-soa-sidebar').css('top', '72px');
            $('.catalog-section .order-list').css('top', '72px');
            
        }
        
        $("body").on('submit', '.auth-popup [name*="system_auth_form"]', function (event) {
            event.preventDefault();
            var form = $(this);
            $.ajax({
                url: BX.message('SITE_DIR') + 'include/components/auth.php?is_ajax_mode=y&is_ajax_auth=y',
                data: form.serialize(),
                type: 'post',
                success: function (html) {
                    form.closest('.auth-popup').html(html);
                }
            });
            
            return false;
        });
        
        $("body").on('click', '[data-header-auth-btn]', function (event) {
            event.preventDefault();
            $(".auth-popup").removeClass('open');
            $(this).closest('.icons').find('.auth-popup').addClass('open');
            return false;
        });
        
        $(".form-group.light input[type=text], .form-group.light input[type=email], .form-group.light input[type=password]").each(function () {
            if ($(this).val().length > 0) {
                $(this).addClass('filled');
            }
        }); 
        
        $("body").on('click', '.cookie-agreement .close', function () {
            $.cookie('b_cookie_agreement_close', 'Y', {'path': '/'});
            $(this).closest('.cookie-agreement').removeClass('open');
        });
        
        $("[data-autoclose]").each(function () {
            var timeout = parseInt($(this).data('autoclose'));
            if (timeout > 0) {
                var progressbar = $(this).find('.progress-bar'), currentPosition = 0, increment = 1;
                
                if (progressbar.length > 0) {
                    increment = ( timeout / 100 ) / 2;

                    var timerId = setInterval(BX.delegate(function () {
                        if (currentPosition >= 100) {
                            clearInterval(timerId);
                        } else {
                            currentPosition+=0.5;
                            progressbar.css('width', currentPosition + '%');
                        }
                    }, this), increment);

                }
                
                setTimeout(BX.delegate(function () {
                    $(this).removeClass('open');
                    $.cookie('b_cookie_agreement_close', 'Y', {'path': '/'});
                }, this), timeout + 1500);
                
                
                
            }
        });
        
       
        BX.addCustomEvent('onAjaxSuccess', function (data) {
            window.CPrime.onAjaxSuccess();
        });
        
        /*BX.addCustomEvent('onComponentAjaxHistoryGetState', function () {
            window.CPrime.lazyloadInit(true);
        });*/
        
        $(document).ajaxSuccess(function() {
            window.CPrime.onAjaxSuccess();
            //let find = $("body .service-popup form");
            //console.log(find);
        });
        
        $(document).ajaxStart(function() {
            window.CPrime.showLoader();

        });
        
        jqmPopup("question", 'include/ajax/form.php?id=QUESTION');
        jqmPopup("callback2", 'include/ajax/form.php?id=callback');
        jqmPopup("callback", 'include/ajax/form.php?id=callback');
        jqmPopup("subscribe", 'include/ajax/subscribe.php');
        jqmPopup("service", 'include/ajax/form.php?getbyid=Y&id=4');
        jqmPopup("offer", 'include/ajax/form.php?id=offer');
        
//        jqmPopup("review", 'include/components/reviews.php');

        this.lazyloadInit();
        this.carouselInit($('[data-carousel]'));
        
        
        
        window.onpopstate = function(event) {
            setTimeout(function () {
                window.CPrime.lazyloadInit(true);
            }, 500);
            
        };
    },
    
    initPreorder: function(options) {
        var basketContainerId = '#' + options['container'] + ' [data-role="preorder-basket"]',
            itemsContainerId = '#' + options['container'] + ' [data-role="preorder-items"]';

        $("body").on('preorder.update', basketContainerId, function (event, params) {
            if (options['ajax_url'] !== undefined)
            {
                var url = options['ajax_url'];
                if (typeof(params) == 'object') {
                    if (params.type == 'add' && params.id !== undefined)
                        url = options['add_url'] + "&id=" + params.id + "&qty=" + params.qty;
                    else if (params.type == 'update' && params.id !== undefined)
                        url = options['update_url'] + "&id=" + params.id + "&qty=" + params.qty;
                    else if (params.type == 'remove' && params.id !== undefined)
                        url = options['remove_url'] + "&id=" + params.id;
                    else if (params.type == 'clear')
                        url = options['clear_url'];
                }
                
                $.ajax({
                    url: url,
                    success: function (response) {
                        $(basketContainerId).html(response);
                    }
                });
            }
        });
        
        $("body").on('click', itemsContainerId + ' [data-role="add"]', function (event) {
            event.preventDefault();
            var id = parseInt($(this).data('item-id')), qtyMeasure = parseFloat($(this).data('item-qty-measure'));
            if (id > 0 && qtyMeasure > 0) {
                if (!$(this).hasClass('checked')) {
                    $(basketContainerId).trigger('preorder.update', {
                        type: 'add',
                        id: id,
                        qty: qtyMeasure
                    });
                    $(this).addClass('checked');
                } else {
                    $(basketContainerId).trigger('preorder.update', {
                        type: 'remove',
                        id: id
                    });
                    $(this).removeClass('checked');
                }
            }
            return false;
        });
        
        
        $("body").on('click', basketContainerId + ' .items .input-container .arrow-up, ' + basketContainerId + ' .items .input-container .arrow-down', function () {
            var item = $(this).parents('.item');
            if (item.length > 0) {
                var qtyRatio = parseFloat(item.data("qty-ratio")),
                    input = item.find("input");
                    
                if ($(this).hasClass('arrow-up')) {
                    input.val(parseFloat(input.val()) + qtyRatio);
                } else {
                    if (parseFloat(input.val()) - qtyRatio < qtyRatio) {
                        input.val(qtyRatio);
                    } else {
                        input.val(parseFloat(input.val()) - qtyRatio);
                    }
                }
                
                $(basketContainerId).trigger('preorder.update', {
                    type: 'update',
                    id: item.data('id'),
                    qty: parseFloat(input.val())
                });
                
            }
            
        });
        
        $("body").on('click', basketContainerId + ' .items .remove', function () {
            var item = $(this).parents('.item');
            if (item !== undefined && item.data('id')) {
                $(basketContainerId).trigger('preorder.update', {
                    type: 'remove',
                    id: item.data('id')
                });
                $(itemsContainerId + ' [data-item-id="'+item.data('id')+'"]').removeClass('checked');
            }
        });
        
        $("body").on('click', basketContainerId + ' a.clear', function () {
                $(basketContainerId).trigger('preorder.update', {
                    type: 'clear'
                });
                $(itemsContainerId + ' [data-role="add"]').removeClass('checked');
        });
        
        $("body").on('click', basketContainerId + ' [data-role="to-basket"]', function () {
            if (options['to_basket'] !== undefined)
            {
                var btn = $(this);
                $(this).addClass('disabled').addClass('loading');
                $(basketContainerId + ' [data-role="errors-container"]').empty();
                $.ajax({
                    url: options['to_basket'],
                    dataType: "json",
                    success: function (response) {

                        btn.removeClass('loading');
                        if (typeof(response) == 'object') {
                            
                            if (response.state == 'success')
                            {
                                if (!!response.redirect)
                                    window.location = response.redirect;
                            }
                            else if (response.state == 'error' && typeof(response.errors) == 'object')
                            {
                                $(basketContainerId + ' [data-role="errors-container"]').html(response.errors.join("<br>"));
                                btn.removeClass('disabled');
                            }
                        }
                    }
                });
            }
        });
    },
    
    carouselInit: function (element) {
        element.each(function () {
            if (!$(this).hasClass('owl-loaded'))
            {
                
                
                var responsive = JSON.parse(decodeURIComponent($(this).attr('data-carousel')));
                var margin = $(this).attr('data-carousel-margin') !== undefined ? parseInt($(this).attr('data-carousel-margin')) : 16;

                if (typeof(responsive) == 'object') {

                    if ($(this).attr('data-carousel-adaptive') !== undefined) {
                        var carouselID = $(this).attr('data-carousel-adaptive') + '';
                        if (typeof(window.CPrime.carouselResponsiveSettings[carouselID]) == 'object') {
                            responsive = window.CPrime.carouselResponsiveSettings[carouselID];
                        } else {
                            var containerWidth = parseInt($(this).closest('.container').width()), itemWidth = parseInt($(this).find("> div:first-child").outerWidth(true));
                            if (containerWidth > 0 && itemWidth > 0)
                            {
                                var count = parseInt(containerWidth / itemWidth), lastWidth = 0;

                                for (var i in responsive) {
                                    if (parseInt(i) > lastWidth)
                                        lastWidth = parseInt(i);
                                }
                                

                                if (responsive[lastWidth] !== undefined && typeof(responsive[lastWidth]) == 'object')
                                {
                                    responsive[lastWidth]['items'] = count > 0 ? count : 1;
                                }

                                window.CPrime.carouselResponsiveSettings[carouselID] = responsive;
                                
                            }
                        }   
                    
                    }
                    
                    

                $(this).owlCarousel({
                        margin: margin,
                        nav: true,
                        dots: false,
                        loop: false,
                        navText: ["<div class='btn btn-light btn-icon hidden-xs'><i class='icon icon-arrow-left-line'></i></div>", "<div class='btn btn-light btn-icon hidden-xs'><i class='icon icon-arrow-right-line'></i></div>"],
                        responsiveClass: true,
                        //autoWidth:true
                        responsive: responsive
                });
            }
        }
        });
    
    },
    
    lazyloadInit: function (immediate) {
        
        var instance;
        immediate = (immediate) || false;
        
        if (immediate) {
            $('[data-lazy-loaded="true"]').css('opacity', '1');
        }

        instance = $('[data-role="lazyload-image"]').Lazy({
            chainable: false,
            bind: "event",
            afterLoad: function(element) {
                if (element.get(0).tagName != "img") {
                    var img = $('<img src="'+element.attr('data-fill-src')+'" data-lazy-loaded="true" class="'+element.attr('data-class')+'" alt="'+element.attr('data-alt')+'" title="'+element.attr('data-title')+'">');
                    element.replaceWith(img);
                }
            }
        });
        
        if (immediate) {
            instance.loadAll();
            
        }
        
        instance = $('[data-role="lazyload-background"]').Lazy({
            chainable: false,
            bind: "event",
            afterLoad: function(element) {

                /*element.css('opacity', 0).fadeTo(200, 1, function () {
                    element.find('.img-lazy-spinner').remove();
                });*/
                element.find('.img-lazy-spinner').remove();
            }
        });
        
        if (immediate)
            instance.loadAll();
        
        instance = $('[data-role="lazyload-image-force"]').Lazy({
            chainable: false,
            bind: "event",
            appendScroll: null,
            afterLoad: function(element) {
                if (element.get(0).tagName != "img") {
                    var img = $('<img src="'+element.attr('data-fill-src')+'" alt="'+element.attr('data-alt')+'" title="'+element.attr('data-title')+'">');
                    element.replaceWith(img);
                    //img.fadeTo(100, 1);
                }
            }
        });
        
        if (immediate)
            instance.loadAll();
        
    },
    
    resizeEvent: function () {
        
        var callback = function () {
            
            // top menu collect
            if (!window.topMenuClone)
                window.topMenuClone = $("#top-menu-container").clone();
            else
                $("#top-menu-container").html(window.topMenuClone.html());
            
            var container = $("#top-menu-container");
            container.removeClass('calc');
            
            var avaliableWidth = parseInt(container.outerWidth()) - 48, sumWidth = 0, arMoreItems = [];

            container.find(".menu-list-0 > li").each(function (index, target) {
                
                sumWidth += parseInt($(target).outerWidth(true));
                
                if (sumWidth > avaliableWidth)
                {
                    //arMoreItems.push($(target));
                    //$(target).remove();
                }
            });
            
            if (arMoreItems.length > 0)
            {
                var moreItem = $('<li data-depth="1" class="has-sub offset-left offset-right"><a href="javascript:void(0)" class="more"></a><div class="sub"><div class="shadow"></div><ul class="menu-list-1"></ul></div></li>'), moreItemSub = moreItem.find(".menu-list-1");
                for (var i=0; i < arMoreItems.length; i++)
                {
                    moreItemSub.append(arMoreItems[i]);
                }
                
                moreItem.find("li.has-sub").each(function () {
                    var depth = parseInt($(this).data('depth') + 1);
                    if (depth < 4)
                    {
                        $(this).attr('data-depth', depth);
                        $(this).find("> .sub > ul").removeClass('menu-list-1').removeClass('menu-list-2').removeClass('menu-list-3').addClass('menu-list-' + depth);
                    }
                    else
                    {
                        $(this).removeClass('has-sub');
                        $(this).find("> .sub").remove();
                    }
                        
                    
                });
                
                
                container.find(".menu-list-0").append(moreItem);
            }
            
            container.addClass('calc');
            
        };
        
        var callback2 = function () {
            
            // top menu collect
            if (!window.topMenuClone2)
                window.topMenuClone2 = $("#top-menu-container-fixed").clone();
            else
                $("#top-menu-container-fixed").html(window.topMenuClone2.html());
            
            var container = $("#top-menu-container-fixed");
            container.removeClass('calc');
            
            var avaliableWidth = parseInt(container.outerWidth()) - 48, sumWidth = 0, arMoreItems = [];

            container.find(".menu-list-0 > li").each(function (index, target) {
                
                sumWidth += parseInt($(target).outerWidth(true));
                
                if (sumWidth > avaliableWidth)
                {
                    //arMoreItems.push($(target));
                    //$(target).remove();
                }
            });
            
            if (arMoreItems.length > 0)
            {
                var moreItem = $('<li data-depth="1" class="has-sub offset-left offset-right"><a href="javascript:void(0)" class="more"></a><div class="sub"><div class="shadow"></div><ul class="menu-list-1"></ul></div></li>'), moreItemSub = moreItem.find(".menu-list-1");
                for (var i=0; i < arMoreItems.length; i++)
                {
                    moreItemSub.append(arMoreItems[i]);
                }
                
                moreItem.find("li.has-sub").each(function () {
                    var depth = parseInt($(this).data('depth') + 1);
                    if (depth < 4)
                    {
                        $(this).attr('data-depth', depth);
                        $(this).find("> .sub > ul").removeClass('menu-list-1').removeClass('menu-list-2').removeClass('menu-list-3').addClass('menu-list-' + depth);
                    }
                    else
                    {
                        $(this).removeClass('has-sub');
                        $(this).find("> .sub").remove();
                    }
                        
                    
                });
                
                
                container.find(".menu-list-0").append(moreItem);
            }
            
            container.addClass('calc');
            
        };
        var fnResize = this.waitResize.call(this, callback, 300);
        var fnResize2 = this.waitResize.call(this, callback2, 300);
        callback.call(this);
        callback2.call(this);
        
        $(window).resize(fnResize);
        $(window).resize(fnResize2);
        //window.onresize = fnResize;
    },
    
    waitResize: function (func, wait, immediate) {
        var timeout, _ = this;
        return function () {
            var context = _, args = arguments;
            var later = function () {
                timeout = null;
                if (!immediate)
                    func.apply(context, args);
            };
            var callNow = immediate && !timeout;
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            if (callNow)
                func.apply(context, args);
        };
    },
    
    setLogoColor: function (color) {
        color = (color) || 'black';
        if (color == 'white') {
            $(".header .logo").addClass('white');
            $(".main-header").removeClass('black');
            $(".header").removeClass('black');
        }
        else
        {
            $(".header .logo").removeClass('white');
            $(".main-header").addClass('black');
            $(".header").addClass('black');
        }
    },
    
    onAjaxSuccess: function () {
        window.CPrime.hideLoader();
        
        var orderListCount = $(".order-list").children().find('.items').children().length;
        $("#orderListCount").text(orderListCount);

        $('.scrollbar-inner').scrollbar();
        $('.form-select').selectpicker(window.CPrime.obSelectOptions);
        
        new ClipboardJS('.btn-clipboard');
        
        $('[data-mask="phone"]').mask(window.arOptions['phone_mask']);
        
        $(".sidebar-menu li.has-sub > a").each(function () {
            if ($(this).attr('onclick') !== undefined) {
                $(this).attr('data-onclick', $(this).attr('onclick'));
                $(this).removeAttr('onclick');
            }
        });
        
        $(".form-group.light input[type=text], .form-group.light input[type=email], .form-group.light input[type=password]").each(function () {
            if ($(this).val().length > 0) {
                $(this).addClass('filled');
            }
        }); 

        if ($(".header").hasClass("header-fixed")) {
            $(".sidebar-right > div:last-child").css('top', '72px');
            $(".sidebar-left > div:last-child").css('top', '72px');
            $(".item-card .consultation-tizer ").css('top', '72px');
            $('.projects-element .consultation-tizer').css('top', '72px');
            $('.order-form .bx-soa-sidebar').css('top', '72px');
            $('.catalog-section .order-list').css('top', '72px');
        }
    
        window.CPrime.lazyloadInit();
        window.CPrime.carouselInit($('[data-carousel]'));
        
    },
    
    ajaxLoadBlocks: function () {
        
        $('.ajax-block').lazy({
            
            ajaxBlock: function (element) {
                var url = element.data('ajax-url');
                
                if (url !== undefined) {
                    BX.ajax({
                        url: url + (document.location.href.indexOf('clear_cache=Y') !== -1 ? '&clear_cache=Y' : ''),
                        method: 'GET',
                        timeout: 30,
                        onsuccess: BX.delegate(function (result) {
                            if (!result)
                                return;

                            var ob = BX.processHTML(result);
                            this.classList.add('loaded');
                            BX(this).innerHTML = ob.HTML;
                            BX.ajax.processScripts(ob.SCRIPT, true);

                        }, element.get(0))
                    });
                }
            }
        });
    },
    
    initBasket: function (options) {
        var self = this, options = (options) || false;
        BX.addCustomEvent(window, 'OnBasketChange', BX.proxy(this.onBasketChange, options));
    },

    onBasketChange: function (options) {
        var self = this;
        if (typeof (self) == 'object') {
            var obCart = $("#" + self.cartId);
            
            BX.ajax({
                url: self.ajaxPath,
                method: 'POST',
                dataType: 'html',
                data: {
                    sessid: BX.bitrix_sessid(),
                    siteId: self.siteId,
                    templateName: self.templateName,
                    arParams: self.arParams
                },
                onsuccess: function (data) {
                    if (data.length > 0)
                         BX(self.cartId).innerHTML = data;
                }
            });
        }
    },
    
    showLoader: function () {
        if ($("body > div[id*='wait_comp_']").length == 0) {
            $("body").append('<div id="wait_comp_system"></div>');
        }
    },
    
    hideLoader: function () {
        if ($("body > div[id*='wait_comp_']").length > 0) {
            $("body > div[id*='wait_comp_']").remove();
        }
    },
    
    openQuestionModal: function () {
        $('.popup').jqmHide();
        $('body').addClass('overflow');
        jqmPopup("question", 'include/ajax/form.php?id=question', true);
    },
    
    openYoutubeModal: function (videoId) {
        $('.popup').jqmHide();
        $('body').removeClass('overflow');
        jqmPopup("youtube", 'include/ajax/youtube.php?id=' + videoId, true);
    },
    
    openServiceOrderModal: function (serviceName) {
        $('.popup').jqmHide();
        $('body').removeClass('overflow');
        jqmPopup('service', 'include/ajax/form.php?id=service&service=' + serviceName + '&clear_cache=' + (window.location.href.indexOf('clear_cache=Y') !== -1 ? 'Y' : 'N'), true);
    },
    
    openReviewsModal: function (reviewID, iblockID) {
        $('.popup').jqmHide();
        $('body').removeClass('overflow');
        jqmPopup('reviews', 'include/components/reviews.php?review_id='+ reviewID + '&iblock_id=' + iblockID, true);
    },
    
    openResumeModal: function (resumeName) {
        $('.popup').jqmHide();
        $('body').removeClass('overflow');
        jqmPopup('resume', 'include/ajax/form.php?id=resume&position=' + resumeName + '&clear_cache=' + (window.location.href.indexOf('clear_cache=Y') !== -1 ? 'Y' : 'N'), true);
    },
    
    
};
$('.rate-card').mouseenter(function(){
    if ($(this).prev().children().find('.dropdown.bootstrap-select.form-select').hasClass('show')){
        $(this).prev().addClass('high-z-index').siblings().removeClass('high-z-index');
    }
});

$(document).ready(function() {
    window.CPrime.initEvents();
    window.CPrime.resizeEvent();
    window.CPrime.ajaxLoadBlocks();
    
    var orderListCount = $(".order-list").children().find('.items').children().length;
    $("#orderListCount").text(orderListCount);

    /*var ajaxBlocks = document.querySelectorAll(".ajax-block"), i = 0;
    if (!!ajaxBlocks && typeof (ajaxBlocks) == 'object' && ajaxBlocks.length > 0) {
        for (i = 0; i < ajaxBlocks.length; i++) {
            var item = ajaxBlocks[i], url = item.getAttribute('data-ajax-url');
            (function (fUrl, fItem) {
                var xhr = new XMLHttpRequest();
                xhr.open("GET", fUrl, true);
                xhr.onreadystatechange = function () {
                    if (xhr.readyState == 4) {
                        fItem.innerHTML = xhr.responseText;
                        fItem.classList.add('loaded');
                        window.CPrime.onAjaxSuccess();
                    }
                };
                xhr.send();
            }).apply(this, [url, item]);


            //console.log(url);
        }
    }*/
    
    
});

/*$(window).on('load', function () {
    if (!$('.preloader').hasClass('hidden')) {
        document.body.classList.add('loaded_hiding');
        window.setTimeout(function () {
            document.body.classList.add('loaded');
            document.body.classList.remove('loaded_hiding');
        }, 500);
    }
});*/