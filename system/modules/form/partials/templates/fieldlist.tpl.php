<?php echo HtmlBootstrap5::box(href: "/form-field/edit/?form_id=" . $form->id . "&redirect_url=" . urlencode($redirect_url), title: "Add a field", button: true, class: 'btn btn-primary mb-2'); ?>

<?php if (!empty($fields)) : ?>
    <table class="table align-middle" id="form_field_list_<?php echo $form->id; ?>">
        <thead>
            <tr>
                <th width="3%"></th>
                <th>Name</th>
                <th>Technical Name</th>
                <th>Type</th>
                <th>Additional Details</th>
                <th width="10%">Actions</th>
            </tr>
        </thead>
        <tbody data-sortable data-on-sort="handleDrop">
            <?php foreach ($fields as $field) : ?>
                <tr id="field_<?php echo $field->id; ?>" style="height: 40px;">
                    <td><i class="bi bi-grip-vertical"></i></td>
                    <td><?php echo StringSanitiser::sanitise($field->name); ?></td>
                    <td><?php echo StringSanitiser::sanitise($field->technical_name); ?></td>
                    <td><?php echo $field->getReadableType(); ?></td>
                    <td><?php echo $field->getAdditionalDetails(); ?></td>
                    <td>
                        <?php
                        echo HtmlBootstrap5::box(
                            href: "/form-field/edit/" . $field->id . "?form_id=" . $form->id . "&redirect_url=" . urlencode($redirect_url),
                            title: "Edit",
                            button: true,
                            class: "btn btn-sm btn-secondary"
                        );

                        echo HtmlBootstrap5::b(
                            href: "/form-field/delete/" . $field->id . "?redirect_url=" . urlencode($redirect_url),
                            title: "Delete",
                            class: "btn btn-sm btn-danger",
                            confirm: "Are you sure you want to delete this form field? (WARNING: there may be existing data saved to this form field!)"
                        );
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <script>
        var handleDrop = async function(e) {
            // Get new ordering and update via ajax
            var ordering = [];
            const rows = document.querySelectorAll("#form_field_list_<?php echo $form->id; ?> tbody tr");
            for (let i = 0; i < rows.length; i++) {
                var id_split = rows.item(i).id.split("_");
                var id = id_split[1];

                ordering.push(id);
            }

            await fetch("/form-field/move/<?php echo $form->id; ?>", {
                method: "POST",
                body: JSON.stringify({
                    ordering: ordering
                }),
            });
        };
    </script>
<?php endif;