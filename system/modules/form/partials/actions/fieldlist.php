<?php

namespace System\Modules\Form;

function fieldlist(\Web $w, array $params = [])
{
    \CmfiveScriptComponentRegister::registerComponent("editField", new \CmfiveScriptComponent("/system/templates/base/dist/editField.js", ["weight" => "200", "type" => "module"]));
    $form_id = $params['form_id'];
    $form = \FormService::getInstance($w)->getForm($form_id);

    if (empty($form->id)) {
        $w->out('Form not found');
        return;
    }

    $w->ctx("form", $form);
    $w->ctx("fields", $form->getFields());
    // Where the field edit and delete actions return to; Forms' own page unless the caller says otherwise
    $w->ctx("redirect_url", $params['redirect_url'] ?? "/form/show/" . $form->id);
}
