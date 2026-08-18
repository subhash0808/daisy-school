<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Helpcenter extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('helpcenter_model');
    }

    public function index()
    {
        $this->requirePrivilege('help_center', 'can_view');
        $this->setMenu('helpcenter/index');
        $category = trim((string) $this->input->get('category', true));
        $search = trim((string) $this->input->get('q', true));
        $role = $this->currentRoleSlug();

        $data = $this->baseData('Help & Training');
        $data['categories'] = $this->helpcenter_model->getCategories();
        $data['articles'] = $this->helpcenter_model->getArticles(array(
            'category_slug' => $category,
            'search'        => $search,
            'role'          => $role,
        ));
        $data['featured'] = $this->helpcenter_model->getArticles(array('featured' => true, 'role' => $role));
        $data['progress'] = $this->helpcenter_model->getProgressMap($this->currentStaffId());
        $data['filters'] = array('category' => $category, 'q' => $search);

        $this->load->view('layout/header', $data);
        $this->load->view('helpcenter/index', $data);
        $this->load->view('layout/footer', $data);
    }

    public function article($slug)
    {
        $this->requirePrivilege('help_center', 'can_view');
        $article = $this->helpcenter_model->getArticleBySlug($slug, $this->currentRoleSlug());
        if (empty($article)) {
            show_404();
        }

        $this->setMenu('helpcenter/index');
        $data = $this->baseData($article['title']);
        $data['article'] = $article;
        $data['progress'] = $this->helpcenter_model->getProgressMap($this->currentStaffId());
        $data['related'] = array_slice($this->helpcenter_model->getArticles(array(
            'category_id' => $article['category_id'],
            'role'        => $this->currentRoleSlug(),
        )), 0, 5);

        $this->load->view('layout/header', $data);
        $this->load->view('helpcenter/article', $data);
        $this->load->view('layout/footer', $data);
    }

    public function context()
    {
        $this->requirePrivilege('help_center', 'can_view');
        $path = trim((string) $this->input->get('path', true), '/');
        $articles = $this->helpcenter_model->getContextArticles($path, $this->currentRoleSlug());
        $items = array();
        foreach ($articles as $article) {
            $items[] = array(
                'title'    => $article['title'],
                'summary'  => $article['summary'],
                'category' => $article['category_name'],
                'url'      => site_url('helpcenter/article/' . $article['slug']),
            );
        }
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array('status' => true, 'items' => $items, 'all_url' => site_url('helpcenter'))));
    }

    public function toggle_progress()
    {
        $this->requirePrivilege('help_center', 'can_view');
        $article_id = (int) $this->input->post('article_id');
        if ($article_id <= 0 || empty($this->helpcenter_model->getArticle($article_id))) {
            $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array('status' => false)));
            return;
        }
        $completed = $this->helpcenter_model->toggleProgress($this->currentStaffId(), $article_id);
        $this->output->set_content_type('application/json')->set_output(json_encode(array('status' => true, 'completed' => $completed)));
    }

    public function manage()
    {
        $this->requireManager('can_view');
        $this->setMenu('helpcenter/manage');
        $data = $this->baseData('Manage Help Content');
        $data['categories'] = $this->helpcenter_model->getCategories(false);
        $data['articles'] = $this->helpcenter_model->getArticles(array('include_inactive' => true));
        $data['edit_category'] = array();
        $edit_category = (int) $this->input->get('category_edit');
        if ($edit_category > 0) {
            $data['edit_category'] = $this->helpcenter_model->getCategory($edit_category);
        }

        $this->load->view('layout/header', $data);
        $this->load->view('helpcenter/manage', $data);
        $this->load->view('layout/footer', $data);
    }

    public function edit($id = 0)
    {
        $this->requireManager($id ? 'can_edit' : 'can_add');
        $this->setMenu('helpcenter/manage');
        $data = $this->baseData($id ? 'Edit Help Article' : 'Add Help Article');
        $data['categories'] = $this->helpcenter_model->getCategories(false);
        $data['article'] = $id ? $this->helpcenter_model->getArticle($id) : array();
        if ($id && empty($data['article'])) {
            show_404();
        }

        $this->load->view('layout/header', $data);
        $this->load->view('helpcenter/form', $data);
        $this->load->view('layout/footer', $data);
    }

    public function save_article()
    {
        $id = (int) $this->input->post('id');
        $this->requireManager($id ? 'can_edit' : 'can_add');
        $title = trim((string) $this->input->post('title', true));
        $category_id = (int) $this->input->post('category_id');
        $content = trim((string) $this->input->post('content', false));
        if ($title === '' || $category_id <= 0 || $content === '') {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Category, title and article content are required.</div>');
            redirect('helpcenter/edit/' . $id);
        }

        $slug = trim((string) $this->input->post('slug', true));
        $slug = $this->makeSlug($slug !== '' ? $slug : $title);
        $base_slug = $slug;
        $suffix = 2;
        while ($this->helpcenter_model->articleSlugExists($slug, $id)) {
            $slug = $base_slug . '-' . $suffix++;
        }

        $roles = $this->input->post('roles');
        $roles = is_array($roles) && !empty($roles) ? array_unique(array_map(array($this, 'cleanRole'), $roles)) : array('all');
        $roles = in_array('all', $roles) ? 'all' : implode(',', $roles);
        $data = array(
            'id'          => $id,
            'category_id' => $category_id,
            'title'       => $title,
            'slug'        => $slug,
            'summary'     => trim((string) $this->input->post('summary', true)),
            'content'     => $content,
            'video_url'   => trim((string) $this->input->post('video_url', true)),
            'screen_paths'=> trim((string) $this->input->post('screen_paths', true)),
            'roles'       => $roles,
            'keywords'    => trim((string) $this->input->post('keywords', true)),
            'sort_order'  => (int) $this->input->post('sort_order'),
            'is_featured' => $this->input->post('is_featured') ? 1 : 0,
            'is_active'   => $this->input->post('is_active') ? 1 : 0,
            'updated_by'  => $this->currentStaffId(),
        );
        if ($id <= 0) {
            $data['created_by'] = $this->currentStaffId();
        }

        $this->helpcenter_model->saveArticle($data);
        $this->session->set_flashdata('msg', '<div class="alert alert-success">Help article saved successfully.</div>');
        redirect('helpcenter/manage');
    }

    public function delete_article($id)
    {
        $this->requireManager('can_delete');
        $this->helpcenter_model->deleteArticle($id);
        $this->session->set_flashdata('msg', '<div class="alert alert-success">Help article deleted.</div>');
        redirect('helpcenter/manage');
    }

    public function save_category()
    {
        $id = (int) $this->input->post('id');
        $this->requireManager($id ? 'can_edit' : 'can_add');
        $name = trim((string) $this->input->post('name', true));
        if ($name === '') {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Category name is required.</div>');
            redirect('helpcenter/manage');
        }
        $slug = trim((string) $this->input->post('slug', true));
        $slug = $this->makeSlug($slug !== '' ? $slug : $name);
        $base_slug = $slug;
        $suffix = 2;
        while ($this->helpcenter_model->categorySlugExists($slug, $id)) {
            $slug = $base_slug . '-' . $suffix++;
        }
        $this->helpcenter_model->saveCategory(array(
            'id'          => $id,
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->input->post('description', true)),
            'icon'        => trim((string) $this->input->post('icon', true)) ?: 'fa-folder-open',
            'color'       => trim((string) $this->input->post('color', true)) ?: '#168aad',
            'sort_order'  => (int) $this->input->post('sort_order'),
            'is_active'   => $this->input->post('is_active') ? 1 : 0,
        ));
        $this->session->set_flashdata('msg', '<div class="alert alert-success">Help category saved.</div>');
        redirect('helpcenter/manage');
    }

    public function delete_category($id)
    {
        $this->requireManager('can_delete');
        $deleted = $this->helpcenter_model->deleteCategory($id);
        $message = $deleted ? 'Help category deleted.' : 'Category has articles. Move or delete those articles first.';
        $type = $deleted ? 'success' : 'warning';
        $this->session->set_flashdata('msg', '<div class="alert alert-' . $type . '">' . $message . '</div>');
        redirect('helpcenter/manage');
    }

    public function cleanRole($role)
    {
        return $this->makeSlug($role, '_');
    }

    private function baseData($title)
    {
        return array(
            'title'       => $title,
            'is_manager'  => $this->isManager(),
            'current_role'=> $this->currentRoleSlug(),
        );
    }

    private function setMenu($sub_menu)
    {
        $this->session->set_userdata('top_menu', 'Help & Training');
        $this->session->set_userdata('sub_menu', $sub_menu);
    }

    private function currentStaffId()
    {
        return (int) $this->customlib->getStaffID();
    }

    private function currentRoleSlug()
    {
        $role = json_decode($this->customlib->getStaffRole(), true);
        return $this->cleanRole(!empty($role['name']) ? $role['name'] : 'all');
    }

    private function isManager($action = 'can_view')
    {
        return (bool) $this->rbac->hasPrivilege('help_content_management', $action);
    }

    private function requireManager($action = 'can_view')
    {
        if (!$this->isManager($action)) {
            access_denied();
        }
    }

    private function requirePrivilege($permission, $action)
    {
        if (!$this->rbac->hasPrivilege($permission, $action)) {
            access_denied();
        }
    }

    private function makeSlug($value, $separator = '-')
    {
        $value = strtolower(trim((string) $value));
        $value = preg_replace('/[^a-z0-9]+/', $separator, $value);
        return trim($value, $separator);
    }
}
