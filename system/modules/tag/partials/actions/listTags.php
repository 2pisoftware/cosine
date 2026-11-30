<?php

namespace System\Modules\Tag;

function listTags(\Web $w, $params = [])
{

    if (empty($params['object'])) {
        return;
    }

    \CmfiveStyleComponentRegister::registerComponent("tag-css", (new \CmfiveStyleComponent("/system/modules/tag/assets/css/style.css", ['weight' => 290])));
    
    $w->ctx('show_all_tags', array_key_exists('show_all_tags', $params) ? !!$params['show_all_tags'] : true);
    $w->ctx('object', $params['object']);

    // Filter tags into a displayable group and a group that only shows on hover
    $tags = \TagService::getInstance($w)->getTagsByObject($params['object']);
    $filtered_tags = ['display' => [], 'hover' => []];

    $tag_str_len = 0;
    if (!empty($tags)) {
        foreach ($tags as $tag) {
            if ($tag_str_len < 10) {
                $filtered_tags['display'][] = ['id' => $tag->id, 'tag' => $tag->tag];
            } else {
                $filtered_tags['hover'][] = ['id' => $tag->id, 'tag' => $tag->tag];
            }

            $tag_str_len += strlen($tag->tag);
        }
    }

    $w->ctx('tags', $filtered_tags);
    $w->ctx("tag_obj_id", get_class($params["object"]) . "_" . $params["object"]->id);
}
