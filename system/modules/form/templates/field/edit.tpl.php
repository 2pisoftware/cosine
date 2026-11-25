<script type="application/json" id="forms_list_data">
    <?php echo json_encode(array_map(fn ($form) => ['id' => $form->id, 'title' => $form->title], FormService::getInstance($w)->getForms() ?: [])); ?>
</script>
<div id="edit_field_app">
    <edit-field-component
        form-id='<?php echo $form_id; ?>'
        field-id='<?php echo $field->id; ?>'
        field='<?php echo json_encode($field->toArray(), JSON_HEX_APOS | JSON_HEX_QUOT); ?>'
        title='<?php echo $title; ?>'
        redirect-url='<?php echo htmlspecialchars($redirect_url, ENT_QUOTES); ?>'
        types='<?php echo json_encode(FormField::getFieldTypes()); ?>'
        metadata='<?php echo json_encode(array_map(fn ($metadata) => $metadata->toArray(), $field->getMetadata() ?: []), JSON_HEX_APOS | JSON_HEX_QUOT); ?>'>
    </edit-field-component>
</div>
