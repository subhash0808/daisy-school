<?php $this->load->view('helpcenter/_styles'); ?>
<div class="content-wrapper">
    <section class="content help-shell">
        <div class="help-article-page">
            <div class="help-breadcrumb"><a href="<?php echo site_url('helpcenter'); ?>">Help Center</a> / <?php echo html_escape($article['category_name']); ?></div>
            <article class="help-document">
                <div class="help-document-head">
                    <span class="label label-default"><?php echo html_escape($article['category_name']); ?></span>
                    <h1><?php echo html_escape($article['title']); ?></h1>
                    <p><?php echo html_escape($article['summary']); ?></p>
                    <button type="button" class="btn btn-sm <?php echo !empty($progress[$article['id']]) ? 'btn-success' : 'btn-default'; ?> help-complete-btn" data-id="<?php echo (int) $article['id']; ?>">
                        <i class="fa <?php echo !empty($progress[$article['id']]) ? 'fa-check-square-o' : 'fa-square-o'; ?>"></i>
                        <span><?php echo !empty($progress[$article['id']]) ? 'Completed' : 'Mark as complete'; ?></span>
                    </button>
                </div>
                <div class="help-document-content"><?php echo $article['content']; ?></div>
                <?php if (!empty($article['video_url'])) { ?>
                    <div class="help-video"><iframe src="<?php echo html_escape($article['video_url']); ?>" allowfullscreen title="Training video"></iframe></div>
                <?php } ?>
            </article>

            <div class="help-related">
                <div class="help-section-head"><h3>Related Guides</h3></div>
                <?php foreach ($related as $item) { if ($item['id'] == $article['id']) continue; ?>
                    <a href="<?php echo site_url('helpcenter/article/' . $item['slug']); ?>"><i class="fa fa-angle-right"></i> <?php echo html_escape($item['title']); ?></a>
                <?php } ?>
            </div>
        </div>
    </section>
</div>
<script>
$(document).on('click', '.help-complete-btn', function () {
    var button = $(this);
    $.post('<?php echo site_url('helpcenter/toggle_progress'); ?>', {article_id: button.data('id'), '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'}, function (response) {
        if (response.status) {
            button.removeClass('btn-success btn-default').addClass(response.completed ? 'btn-success' : 'btn-default');
            button.find('i').attr('class', 'fa ' + (response.completed ? 'fa-check-square-o' : 'fa-square-o'));
            button.find('span').text(response.completed ? 'Completed' : 'Mark as complete');
        }
    }, 'json');
});
</script>
