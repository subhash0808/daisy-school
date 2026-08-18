<?php $this->load->view('helpcenter/_styles'); ?>
<div class="content-wrapper">
    <section class="content help-shell">
        <div class="help-topbar">
            <div class="help-title">
                <h2><i class="fa fa-life-ring"></i> Help & Training</h2>
                <p>Software entry, setup aur reports ke liye step-by-step guidance.</p>
            </div>
            <div class="help-actions">
                <?php if ($is_manager) { ?>
                    <a href="<?php echo site_url('helpcenter/manage'); ?>" class="btn btn-default"><i class="fa fa-pencil-square-o"></i> Manage Content</a>
                <?php } ?>
            </div>
        </div>

        <?php
        $total_articles = count($articles);
        $completed = 0;
        foreach ($articles as $item) {
            if (!empty($progress[$item['id']])) {
                $completed++;
            }
        }
        $percentage = $total_articles > 0 ? round(($completed / $total_articles) * 100) : 0;
        ?>
        <div class="help-topbar">
            <form class="help-search" action="<?php echo site_url('helpcenter'); ?>" method="get">
                <input type="text" class="form-control" name="q" value="<?php echo html_escape($filters['q']); ?>" placeholder="Search: fee collection, admission, voucher, attendance...">
                <?php if ($filters['category'] !== '') { ?><input type="hidden" name="category" value="<?php echo html_escape($filters['category']); ?>"><?php } ?>
                <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Search</button>
            </form>
            <div class="help-progress" title="Your training progress">
                <div><strong><?php echo $percentage; ?>%</strong><br><small>Completed</small></div>
                <div class="help-progress-bar"><span style="width:<?php echo $percentage; ?>%"></span></div>
            </div>
        </div>

        <div class="help-category-grid">
            <?php foreach ($categories as $category) { ?>
                <a class="help-category <?php echo $filters['category'] === $category['slug'] ? 'active' : ''; ?>" style="--cat-color:<?php echo html_escape($category['color']); ?>" href="<?php echo site_url('helpcenter?category=' . rawurlencode($category['slug'])); ?>">
                    <span class="help-category-icon"><i class="fa <?php echo html_escape($category['icon']); ?>"></i></span>
                    <span><strong><?php echo html_escape($category['name']); ?></strong><small><?php echo (int) $category['article_count']; ?> guide(s)</small></span>
                </a>
            <?php } ?>
        </div>

        <div class="help-section-head">
            <h3><?php echo $filters['q'] !== '' ? 'Search Results' : ($filters['category'] !== '' ? 'Category Guides' : 'Recommended Guides'); ?></h3>
            <?php if ($filters['q'] !== '' || $filters['category'] !== '') { ?><a href="<?php echo site_url('helpcenter'); ?>">Clear filters</a><?php } ?>
        </div>

        <?php if (empty($articles)) { ?>
            <div class="help-empty"><i class="fa fa-search fa-2x"></i><h4>No matching guide found</h4><p>Different keyword try karein ya category clear karein.</p></div>
        <?php } else { ?>
            <div class="help-article-grid">
                <?php foreach ($articles as $article) { $done = !empty($progress[$article['id']]); ?>
                    <article class="help-article-card <?php echo $done ? 'complete' : ''; ?>">
                        <span class="help-article-mark"><i class="fa <?php echo $done ? 'fa-check' : html_escape($article['category_icon']); ?>"></i></span>
                        <div class="help-article-body">
                            <h4><a href="<?php echo site_url('helpcenter/article/' . $article['slug']); ?>"><?php echo html_escape($article['title']); ?></a></h4>
                            <p><?php echo html_escape($article['summary']); ?></p>
                            <div class="help-meta"><span><i class="fa fa-folder-o"></i> <?php echo html_escape($article['category_name']); ?></span><?php if ($article['is_featured']) { ?><span><i class="fa fa-star"></i> Recommended</span><?php } ?></div>
                        </div>
                    </article>
                <?php } ?>
            </div>
        <?php } ?>
    </section>
</div>
