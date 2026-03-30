<div data-code="<?=$arParams['CODE']?>" class="wrapper-section <?=$arParams['BACKGROUND']?>">
<div class="embed-responsive embed-responsive-16by9">
    <iframe width="100%" height="450" src="https://www.youtube.com/embed/OeJy04o226k?autoplay=1&ref-0" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
	</div>
    <div class="container">
    <div class="section-name">
            <div class="title h2"></div>
                       
    </div>
            
            <!-- <video src="/upload/medialibrary/fbe/Antonovka.mp4" type="video/mp4"></video> -->

          
            
    </div>
    <!-- <div class="wrapper">
        <video class="video" controls="" width="100%" height="100%" name="media" poster="/upload/iblock/b82/b8273fc2d494039e5536e79601d87ae4.jpg" style="object-fit: cover;">

            <source src="/upload/medialibrary/fbe/Antonovka.mp4" type="video/mp4">
                Тег video не поддерживается вашим браузером. <a href="/upload/medialibrary/fbe/Antonovka.mp4">Скачайте видео</a>
        </video>
        
    </div> -->
</div>
<style type="text/css">
    .wrapper{
    //display:table;
    width:auto;
    position:relative;
    width:100%;
}
.playpause {
    //background-image:url(http://png-4.findicons.com/files/icons/2315/default_icon/256/media_play_pause_resume.png);
    //background-repeat:no-repeat;
    width: 50%;
    height: 50%;
    position: absolute;
    left: 0%;
    right: 0%;
    top: 0%;
    bottom: 0%;
    margin: auto;
    border: 2px solid white;
    background-position: center;
    max-height: 90px;
    max-width: 90px;
    border-radius: 50%;
    min-width: 40px;
    min-height: 40px;
}

.playpause::after {
    content: ''; 
    position: absolute; /* Абсолютное позиционирование */
    left: 37px;
    bottom: 20px;
    border: 20px solid transparent;
    border-left: 20px solid white;
   }

mbed-responsive {
    position: relative;
    display: block;
    width: 100%;
    padding: 0;
    overflow: hidden
}

.embed-responsive:before {
    display: block;
    content: ""
}

.embed-responsive .embed-responsive-item,.embed-responsive embed,.embed-responsive iframe,.embed-responsive object,.embed-responsive video {
    position: absolute;
    top: 0;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border: 0
}

.embed-responsive-16by9:before {
    padding-top: 56.25%
}

</style>

<script type="text/javascript">
    $('.video').parent().click(function () {
      if($(this).children(".video").get(0).paused){        $(this).children(".video").get(0).play();   $(this).children(".playpause").fadeOut();
        }else{       $(this).children(".video").get(0).pause();
      $(this).children(".playpause").fadeIn();
        }
    });
</script>
<!-- <div data-code="<?=$arParams['CODE']?>" class="wrapper-section <?=$arParams['BACKGROUND']?>">
    <div class="container">
    <div class="section-name">
            <div class="title h2">3Д тур</div>
                       
            </div>
            <iframe width="560" height="315" src="https://www.youtube.com/embed/6rf0IJs4Pao" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    </div>
</div>
<div data-code="<?=$arParams['CODE']?>" class="wrapper-section <?=$arParams['BACKGROUND']?>">
    <div class="container">
    <div class="section-name">
            <div class="title h2">Расположение площадок</div>
                       
            </div>
            <iframe width="560" height="315" src="https://www.youtube.com/embed/6rf0IJs4Pao" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    </div>
</div> -->