<?php

function show_GET(Web $w)
{
    list($form_id) = $w->pathMatch();
    if (empty($form_id)) {
        $w->error("Form not found", "/form");
    }
    
    $form = FormService::getInstance($w)->getForm(intval($form_id));

    if (empty($form->id)) {
        $w->error('Form not found', '/form');
    }

    $w->ctx("title", "Form: " . $form->printSearchTitle());
    $w->ctx("form", $form);
    $w->ctx("preview", HtmlBootstrap5::multiColForm(FormService::getInstance($w)->buildPreviewForm($form), "/form/show/" . $form->id . "?preview=1"));

    $events = $form->getFormEvents();
    $processors = [];
    if (!empty($events)) {
        //prepare events table
        $event_table_headers = ['Name', 'Type', 'ON/Off', 'Application', 'Processor', 'Settings', 'Actions'];
        $event_table = [];
        foreach ($events as $event) {
            $event_table[] = [
                StringSanitiser::sanitise($event->title),
                StringSanitiser::sanitise($event->event_type),
                $event->is_active ? 'ON' : 'OFF',
                !empty($event->form_application_id) ? StringSanitiser::sanitise(FormService::getInstance($w)->getFormApplication($event->form_application_id)->title) : 'None',
                $event->module . '.' . $event->class,
                // add settings
                str_replace(',', ',<br>', $event->settings),
                HtmlBootstrap5::buttonGroup(
                    HtmlBootstrap5::box(
                        href: '/form-event/edit/' . $event->id . '?form_id=' . $form->id,
                        title: 'Edit',
                        class: 'btn btn-sm btn-secondary',
                        button: true,
                    ) .
                    HtmlBootstrap5::b(
                        href: '/form-event/delete/' . $event->id,
                        title: 'Delete',
                        confirm: 'Are you sure you want to delete this event?',
                        class: 'btn btn-sm btn-danger',
                    ) .
                    HtmlBootstrap5::box(
                        href: '/form-event/settings/' . $event->id . '?form_id=' . $form->id,
                        title: 'Edit Settings',
                        class: 'btn btn-sm btn-info',
                        button: true,
                    )
                )
            ];
        }
        $w->ctx('event_table', HtmlBootstrap5::table($event_table, null, 'tablesorter', $event_table_headers));
    }
}
