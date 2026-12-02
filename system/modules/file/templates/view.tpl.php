<h4 class="m-0 p-0"><?php echo $attachment->title ?></h4>
<p class="m-0 p-0"><?php echo $attachment->description ?></p>

<?php
if (!empty($owner)) {
    $contact = $owner->getContact();
    if (!empty($contact)) {
        echo "Owner: " . ($contact->getFullName() ?: $contact->email);
    } else {
        // if there isn't a contact for this user
        // fallback to the user id
        echo "Owner: User (" . $user->id . ")";
    }
}
?>

<p>
    Created by:
    <?php if (!empty($creator)) {
        $creator_contact = $creator->getContact();
        echo $creator_contact->getFullName() ?: $creator_contact->email;
    } ?>
</p>

<div>
    <a
        href="/file/atfile/<?php echo $attachment->id; ?>"
        target="_blank"
        class="btn btn-primary">
        Open in new tab
    </a>

    <a
        href="/file-image/metadata/<?php echo $attachment->id; ?>"
        target="_blank"
        class="btn btn-primary">
        View metadata
    </a>
</div>

<?php if ($attachment->isImage()) : ?>
    <div>
        <img
            class="w-auto mw-100 h-auto"
            data-caption="<?php echo $attachment->title; ?>"
            src="<?php echo $attachment->getViewUrl(); ?>" />
    </div>
<?php elseif ($attachment->isDocument()) :
    echo $attachment->getDocumentEmbedHtml();
else : ?>
    <div
        class="img-thumbnail
            bi-filetype-doc
            bi-filetype-<?php echo end(explode(".", $attachment->filename)) ?>
            text-center"
        style="font-size: 7rem; width: 210px; height: 210px;">
    </div>
<?php endif; ?>