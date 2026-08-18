<?php $this->load->view('helpcenter/_styles'); ?>
<script src="<?php echo base_url(); ?>backend/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
<div class="content-wrapper">
    <section class="content help-shell">
        <?php echo $this->session->flashdata('msg'); ?>
        <div class="help-topbar">
            <div class="help-title"><h2><?php echo empty($article) ? 'Add Help Article' : 'Edit Help Article'; ?></h2><p>Article ko role aur software screen ke saath map karein.</p></div>
            <div class="help-actions"><a href="<?php echo site_url('helpcenter/manage'); ?>" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back</a></div>
        </div>

        <form method="post" action="<?php echo site_url('helpcenter/save_article'); ?>" class="help-panel help-form">
            <?php echo $this->customlib->getCSRF(); ?>
            <input type="hidden" name="id" value="<?php echo !empty($article['id']) ? (int) $article['id'] : 0; ?>">
            <div class="help-panel-body">
                <div class="row">
                    <div class="col-md-4"><div class="form-group"><label>Category *</label><select name="category_id" class="form-control" required><option value="">Select</option><?php foreach ($categories as $category) { ?><option value="<?php echo (int) $category['id']; ?>" <?php echo !empty($article['category_id']) && $article['category_id'] == $category['id'] ? 'selected' : ''; ?>><?php echo html_escape($category['name']); ?></option><?php } ?></select></div></div>
                    <div class="col-md-8"><div class="form-group"><label>Article Title *</label><input type="text" name="title" class="form-control" required value="<?php echo html_escape(isset($article['title']) ? $article['title'] : ''); ?>"></div></div>
                </div>
                <div class="form-group"><label>Short Summary</label><input type="text" name="summary" maxlength="500" class="form-control" value="<?php echo html_escape(isset($article['summary']) ? $article['summary'] : ''); ?>"></div>
                <div class="form-group"><label>Step-by-step Content *</label><textarea name="content" id="help-content-editor" rows="16" class="form-control" required><?php echo html_escape(isset($article['content']) ? $article['content'] : ''); ?></textarea></div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label>Screen Paths</label><textarea name="screen_paths" rows="4" class="form-control" placeholder="student/create, student/edit/*"><?php echo html_escape(isset($article['screen_paths']) ? $article['screen_paths'] : ''); ?></textarea><small>Comma ya new line se multiple path. Dynamic ID ke liye * use karein.</small></div></div>
                    <div class="col-md-6"><div class="form-group"><label>Search Keywords</label><textarea name="keywords" rows="4" class="form-control" placeholder="admission, student, DOB, documents"><?php echo html_escape(isset($article['keywords']) ? $article['keywords'] : ''); ?></textarea><small>User in words se article search kar sakta hai.</small></div></div>
                </div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label>Training Video Embed URL</label><input type="url" name="video_url" class="form-control" placeholder="https://www.youtube.com/embed/..." value="<?php echo html_escape(isset($article['video_url']) ? $article['video_url'] : ''); ?>"></div></div>
                    <div class="col-md-3"><div class="form-group"><label>Slug</label><input type="text" name="slug" class="form-control" placeholder="auto-from-title" value="<?php echo html_escape(isset($article['slug']) ? $article['slug'] : ''); ?>"></div></div>
                    <div class="col-md-3"><div class="form-group"><label>Display Order</label><input type="number" name="sort_order" class="form-control" value="<?php echo isset($article['sort_order']) ? (int) $article['sort_order'] : 0; ?>"></div></div>
                </div>
                <?php $selected_roles = !empty($article['roles']) ? explode(',', $article['roles']) : array('all'); ?>
                <div class="form-group help-role-options"><label style="display:block">Available For</label><?php foreach (array('all'=>'All Roles','super_admin'=>'Super Admin','admin'=>'Admin','teacher'=>'Teacher','accountant'=>'Accountant','receptionist'=>'Receptionist') as $key=>$label) { ?><label><input type="checkbox" name="roles[]" value="<?php echo $key; ?>" <?php echo in_array($key, $selected_roles) ? 'checked' : ''; ?>> <?php echo $label; ?></label><?php } ?></div>
                <div class="form-group help-role-options"><label><input type="checkbox" name="is_featured" value="1" <?php echo !empty($article['is_featured']) ? 'checked' : ''; ?>> Featured guide</label><label><input type="checkbox" name="is_active" value="1" <?php echo empty($article) || !empty($article['is_active']) ? 'checked' : ''; ?>> Active</label></div>
            </div>
            <div class="help-panel-body text-right" style="border-top:1px solid #e1e8ed"><a href="<?php echo site_url('helpcenter/manage'); ?>" class="btn btn-default">Cancel</a> <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save Article</button></div>
        </form>
    </section>
</div>
<script>$(function(){ $('#help-content-editor').wysihtml5({toolbar:{image:false}}); });</script>
