<div class="row panel">
    <div class="col-12 col-sm-9">
        <div class="mt-2 text-break">Description: <?php echo StringSanitiser::sanitise($form->description); ?></div>
    </div>
    <div class="col-12 col-sm-3">
        <?php echo HtmlBootstrap5::b(href: "/form/export/" . $form->id, title: "Export", class: 'float-end btn-secondary'); ?>
    </div>
</div>

<div class="tabs mt-4">
    <div class="tab-head">
        <a href="#fields">Fields</a>
        <a href="#preview">Preview</a>
        <a href="#mapping">Mapping</a>
        <a href="#row_template">Row Templates</a>
        <a href="#summary_template">Summary Template</a>
        <a href="#events">Events</a>
    </div>
    <div class="tab-body">
        <div id="fields">
            <?php echo $w->partial('fieldlist', ['form_id' => $form->id], 'form'); ?>
        </div>
        <div id="preview">
            <div class="row">
                <?php echo $preview; ?>
            </div>
        </div>
        <div id="mapping">
            <div class="row">
                <form action="/form-mapping/edit/?form_id=<?php echo $form->id; ?>" method="POST">
                    <div class="row">
                        <?php
                        $mapping_names = Config::get('form.mapping');
                        if (!empty($mapping_names)) {
                            foreach ($mapping_names as $mapping_name) {
                                $mapping = FormService::getInstance($w)->getFormMapping($form, $mapping_name);
                                $type = empty($mapping) ? "none" : $mapping->getMappingType();
                                ?>
                                <div class="col-sm-12 col-md-3">
                                    <div class="card m-2">
                                        <div class="card-body">
                                            <h5 class="card-title"><?php echo $mapping_name; ?></h5>
                                            <div class="form-check">
                                                <?php echo HtmlBootstrap5::radio(strtolower($mapping_name) . "_none", $mapping_name, $type, "none", "form-check-input"); ?>
                                                <label class="form-check-label" for="<?php echo strtolower($mapping_name); ?>_none">None</label>
                                            </div>
                                            <div class="form-check">
                                                <?php echo HtmlBootstrap5::radio(strtolower($mapping_name) . "_single", $mapping_name, $type, "single", "form-check-input"); ?>
                                                <label class="form-check-label" for="<?php echo strtolower($mapping_name); ?>_single">Single</label>
                                            </div>
                                            <div class="form-check">
                                                <?php echo HtmlBootstrap5::radio(strtolower($mapping_name) . "_multiple", $mapping_name, $type, "multiple", "form-check-input"); ?>
                                                <label class="form-check-label" for="<?php echo strtolower($mapping_name); ?>_multiple">Multiple</label>
                                            </div>
                                            <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        }
                        ?>
                    </div>
                    <div class="row">
                        <div class="col-12 m-2">
                            <button id="form_mapping_save" class="btn btn-primary">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div id="row_template" class="clearfix">
            <?php
            echo HtmlBootstrap5::multiColForm([
                "Row templates" => [
                    [new \Html\Cmfive\CodeMirrorEditor([
                        "id|name" => "header_template",
                        "label" => "Header row template",
                        "value" => $form->header_template,
                    ])],
                    [new \Html\Cmfive\CodeMirrorEditor([
                        "id|name" => "row_template",
                        "label" => "Item row template",
                        "value" => $form->row_template,
                    ])]
                    // [["Header row template", "textarea", "header_template", $form->header_template, null, "4", "codemirror"]],
                    // [["Item row template", "textarea", "row_template", $form->row_template, null, "6", "codemirror"]]
                ]
            ], "/form/edit/" . $form->id . "?redirect_url=" . urlencode("/form/show/" . $form->id) . "#row_template", "POST");
            ?>
        </div>
        <div id="summary_template" class="clearfix">
            <?php
            echo HtmlBootstrap5::multiColForm([
                "Summary template" => [
                    [new \Html\Cmfive\CodeMirrorEditor([
                        "id|name" => "Summary_template",
                        "value" => $form->summary_template,
                    ])]
                    // [["", "textarea", "summary_template", $form->summary_template, null, "4", "codemirror"]],
                ]
            ], "/form/edit/" . $form->id . "?redirect_url=" . urlencode("/form/show/" . $form->id) . "#summary_template", "POST");
            ?>
        </div>
        <div id="events">
            <h3>Events</h3>
            <div class="row">
                <div class="col">
                    <?php echo HtmlBootstrap5::box(href: '/form-event/edit?form_id=' . $form->id, title: 'Add New Event', button: true, class: 'btn btn-primary'); ?>
                </div>
            </div>

            <?php if (!empty($event_table)) {
                echo $event_table;
            } ?>
        </div>
    </div>
</div>