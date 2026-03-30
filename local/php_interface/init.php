<?php

//\Bitrix\Main\EventManager::getInstance()->addEventHandler('main', 'onBeforeProlog', function () {
//    global $USER;
//    if($USER->IsAuthorized()){
//        var_dump($USER->GetUserGroupArray());
//
//        $cache = \Bitrix\Main\Application::getInstance()->getManagedCache();
//        $cacheId = 'userGroups';
//        if ($cache->read(36000000, $cacheId)) {
//            $vars = $cache->get($cacheId); // достаем переменные из кеша
//        } else {
//            $key = \Bitrix\Main\UserGroupTable::getList(['filter'=>['GROUP_ID'=>6]])->fetchAll();
//            \Bitrix\Main\Diag\Debug::dump($key);
////        $cache->set($cacheId, array("key" => $value)); // записываем в кеш
//        }
//    }
//
//});

// добавляем информацию о группах пользователя в список в админке
\Bitrix\Main\EventManager::getInstance()->addEventHandler('main', 'OnAdminListDisplay', function ($event) {
    if ($event->table_id == "tbl_user") {
        // добавляем заголовок в таблицу
        $event->AddHeaders(array(
            array(
                "id" => "GROUP_IDS",
                "content" => "Группа",
                "sort" => "ptv_cnt",
                "default" => true,
                "align" => "center",
            ),
        ));
        // храним группы для получения одним запросом
        $allGroups = [];


        // проходим по всем строкам для получения и кеширования айдишников групп
        /**
         * @var CAdminUiListRow $aRow
         */
        foreach ($event->aRows as &$aRow) {
            // получим группы пользователя
            $id = $aRow->id;
            $groups = CUser::GetUserGroup($id);
            $allGroups = array_merge($allGroups,$groups);
            $aRow->aFields['GROUP_IDS']['values'] = $groups;

            $aRow->aFields['GROUP_IDS']['view'] = [
                "type" => "html",
                "value" => implode(', ', $groups)
            ];
        }
        $allGroups = array_unique($allGroups);

        //извлекаем стандартные неиспользуемые группы
        $filteredGroups = array_filter($allGroups,function($gr){
            return !($gr >=2 && $gr <= 4);
        });

        // получим информацю об отфильтрованных группах
        $arGroups = [];
        $filter = array
        (
            "ID" => implode(' | ',$filteredGroups),
            "ACTIVE" => "Y",
        );
        $rsGroups = CGroup::GetList(($by = "c_sort"), ($order = "desc"), $filter);
        while ($group = $rsGroups->GetNext()) {
            $arGroups[$group['ID']] = $group;
        }


        // присвоим подробную информацию о группе - пользователю
        foreach ($event->aRows as &$aRow) {
            $userGroupsIds = $aRow->aFields['GROUP_IDS']['values'];
            $userGroupsArtStr = [];
            foreach ($userGroupsIds as $userGroup) {
                $userGroup = $arGroups[$userGroup];
                if($userGroup){
                    $userGroupsArtStr[] = '<a href="/bitrix/admin/group_edit.php?lang=ru&ID='.$userGroup['ID'].'">['.$userGroup['ID'].'] '.$userGroup['NAME'].'</a>';
                }
            }

            // вставляем информацию о группах в строку с пользователем
            $aRow->aFields['GROUP_IDS']['view'] = [
                "type" => "html",
                "value" => implode(',<br>', $userGroupsArtStr)
            ];
        }
    }
});
