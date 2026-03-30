<?php
$aMenuLinks = Array(
	Array(
		"Профиль пользователя", 
		"/personal/index.php", 
		Array(), 
		Array(
                    
                ), 
		"\$GLOBALS['USER']->IsAuthorized()"
	),
        
        Array(
		"Выход", 
		"?logout=yes", 
		Array(), 
		Array(
                    
                ), 
		"\$GLOBALS['USER']->IsAuthorized()" 
	),
    
);
?>