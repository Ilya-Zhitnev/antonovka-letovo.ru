<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

if(!CModule::IncludeModule("nextype.prime"))
    die('Error include nextype.prime module');

$containerId = "youtube-" . randString(6);
$youtubeId = trim(htmlspecialcharsbx($_REQUEST['id']));
?><div class="popup-content w-600 no-padding"><div id="<?=$containerId?>"></div></div>
<script>
window.youtubePlayer = new YT.Player('<?=$containerId?>', {
    height: '450',
    width: '100%',
    videoId: '<?=$youtubeId?>',
    playerVars: {
        autoplay: 1,
        controls: 1,
        disablekb: 1,
        iv_load_policy: 3,
        modestbranding: 1,
        rel: 0,
        showinfo: 0
    }
    
});
</script>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php");?>