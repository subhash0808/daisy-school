<?php $this->load->view('helpcenter/_styles'); ?>
<div class="content-wrapper">
    <section class="content help-shell">
        <?php echo $this->session->flashdata('msg'); ?>
        <div class="help-topbar">
            <div class="help-title"><h2>Manage Help Content</h2><p>Categories, guidance articles, roles aur screen mapping manage karein.</p></div>
            <div class="help-actions"><a href="<?php echo site_url('helpcenter'); ?>" class="btn btn-default"><i class="fa fa-eye"></i> View Help Center</a><a href="<?php echo site_url('helpcenter/edit'); ?>" class="btn btn-primary"><i class="fa fa-plus"></i> Add Article</a></div>
        </div>

        <div class="help-manager-grid">
            <div class="help-panel">
                <div class="help-panel-head"><h3><?php echo empty($edit_category) ? 'Add Category' : 'Edit Category'; ?></h3></div>
                <div class="help-panel-body">
                    <form method="post" action="<?php echo site_url('helpcenter/save_category'); ?>" class="help-form">
                        <?php echo $this->customlib->getCSRF(); ?>
                        <input type="hidden" name="id" value="<?php echo !empty($edit_category['id']) ? (int) $edit_category['id'] : 0; ?>">
                        <div class="form-group"><label>Name *</label><input type="text" name="name" class="form-control" required value="<?php echo html_escape(isset($edit_category['name']) ? $edit_category['name'] : ''); ?>"></div>
                        <div class="form-group"><label>Description</label><input type="text" name="description" class="form-control" value="<?php echo html_escape(isset($edit_category['description']) ? $edit_category['description'] : ''); ?>"></div>
                        <div class="row">
                            <div class="col-xs-7"><div class="form-group"><label>Icon</label><input type="text" name="icon" class="form-control" placeholder="fa-book" value="<?php echo html_escape(isset($edit_category['icon']) ? $edit_category['icon'] : 'fa-folder-open'); ?>"></div></div>
                            <div class="col-xs-5"><div class="form-group"><label>Color</label><input type="color" name="color" class="form-control" value="<?php echo html_escape(isset($edit_category['color']) ? $edit_category['color'] : '#168aad'); ?>"></div></div>
                        </div>
                        <div class="row">
                            <div class="col-xs-6"><div class="form-group"><label>Order</label><input type="number" name="sort_order" class="form-control" value="<?php echo isset($edit_category['sort_order']) ? (int) $edit_category['sort_order'] : 0; ?>"></div></div>
                            <div class="col-xs-6"><div class="form-group"><label>Status</label><div class="checkbox"><label><input type="checkbox" name="is_active" value="1" <?php echo empty($edit_category) || !empty($edit_category['is_active']) ? 'checked' : ''; ?>> Active</label></div></div></div>
                        </div>
                        <button class="btn btn-primary" type="submit"><i class="fa fa-save"></i> Save Category</button>
                        <?php if (!empty($edit_category)) { ?><a href="<?php echo site_url('helpcenter/manage'); ?>" class="btn btn-default">Cancel</a><?php } ?>
                    </form>
                </div>
                <div class="help-panel-body" style="border-top:1px solid #e1e8ed">
                    <?php foreach ($categories as $category) { ?>
                        <div class="help-category-row">
                            <span><i class="help-color-dot" style="background:<?php echo html_escape($category['color']); ?>"></i><strong><?php echo html_escape($category['name']); ?></strong><br><small><?php echo (int) $category['article_count']; ?> article(s)</small></span>
                            <span><a class="btn btn-xs btn-default" href="<?php echo site_url('helpcenter/manage?category_edit=' . $category['id']); ?>" title="Edit"><i class="fa fa-pencil"></i></a> <a class="btn btn-xs btn-danger" href="<?php echo site_url('helpcenter/delete_category/' . $category['id']); ?>" onclick="return confirm('Delete this category?')" title="Delete"><i class="fa fa-trash"></i></a></span>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <div class="help-panel">
                <div class="help-panel-head"><h3>Help Articles</h3><span class="badge"><?php echo count($articles); ?></span></div>
                <div class="table-responsive">
                    <table class="table table-hover mb0">
                        <thead><tr><th>Article</th><th>Category</th><th>Screen Mapping</th><th>Status</th><th class="text-right">Action</th></tr></thead>
                        <tbody>
                        <?php foreach ($articles as $article) { ?>
                            <tr>
                                <td><strong><?php echo html_escape($article['title']); ?></strong><br><small><?php echo html_escape($article['summary']); ?></small></td>
                                <td><?php echo html_escape($article['category_name']); ?></td>
                                <td><small><?php echo nl2br(html_escape($article['screen_paths'])); ?></small></td>
                                <td><span class="help-status <?php echo $article['is_active'] ? 'on' : 'off'; ?>"><?php echo $article['is_active'] ? 'Active' : 'Inactive'; ?></span><?php if ($article['is_featured']) { ?><br><small><i class="fa fa-star"></i> Featured</small><?php } ?></td>
                                <td class="text-right nowrap"><a href="<?php echo site_url('helpcenter/article/' . $article['slug']); ?>" class="btn btn-xs btn-default" title="Preview"><i class="fa fa-eye"></i></a> <a href="<?php echo site_url('helpcenter/edit/' . $article['id']); ?>" class="btn btn-xs btn-primary" title="Edit"><i class="fa fa-pencil"></i></a> <a href="<?php echo site_url('helpcenter/delete_article/' . $article['id']); ?>" class="btn btn-xs btn-danger" onclick="return confirm('Delete this help article?')" title="Delete"><i class="fa fa-trash"></i></a></td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
