<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Helpcenter_model extends MY_Model
{
    public function getCategories($active_only = true)
    {
        $this->db->select('help_categories.*, COUNT(help_articles.id) AS article_count');
        $this->db->from('help_categories');
        $this->db->join('help_articles', 'help_articles.category_id = help_categories.id AND help_articles.is_active = 1', 'left');
        if ($active_only) {
            $this->db->where('help_categories.is_active', 1);
        }
        $this->db->group_by('help_categories.id');
        $this->db->order_by('help_categories.sort_order', 'asc');
        $this->db->order_by('help_categories.name', 'asc');
        return $this->db->get()->result_array();
    }

    public function getCategory($id)
    {
        return $this->db->get_where('help_categories', array('id' => (int) $id))->row_array();
    }

    public function saveCategory($data)
    {
        if (!empty($data['id'])) {
            $id = (int) $data['id'];
            unset($data['id']);
            $data['updated_at'] = date('Y-m-d H:i:s');
            $this->db->where('id', $id)->update('help_categories', $data);
            return $id;
        }

        unset($data['id']);
        $this->db->insert('help_categories', $data);
        return $this->db->insert_id();
    }

    public function categorySlugExists($slug, $exclude_id = 0)
    {
        $this->db->where('slug', $slug);
        if ($exclude_id > 0) {
            $this->db->where('id !=', (int) $exclude_id);
        }
        return $this->db->count_all_results('help_categories') > 0;
    }

    public function deleteCategory($id)
    {
        $count = $this->db->where('category_id', (int) $id)->count_all_results('help_articles');
        if ($count > 0) {
            return false;
        }
        return $this->db->where('id', (int) $id)->delete('help_categories');
    }

    public function getArticles($filters = array())
    {
        $this->db->select('help_articles.*, help_categories.name AS category_name, help_categories.slug AS category_slug, help_categories.icon AS category_icon, help_categories.color AS category_color');
        $this->db->from('help_articles');
        $this->db->join('help_categories', 'help_categories.id = help_articles.category_id');

        if (empty($filters['include_inactive'])) {
            $this->db->where('help_articles.is_active', 1);
            $this->db->where('help_categories.is_active', 1);
        }
        if (!empty($filters['category_id'])) {
            $this->db->where('help_articles.category_id', (int) $filters['category_id']);
        }
        if (!empty($filters['category_slug'])) {
            $this->db->where('help_categories.slug', $filters['category_slug']);
        }
        if (!empty($filters['featured'])) {
            $this->db->where('help_articles.is_featured', 1);
        }
        if (!empty($filters['role']) && $filters['role'] !== 'all') {
            $role = $this->db->escape_str($filters['role']);
            $this->db->where("(help_articles.roles = 'all' OR FIND_IN_SET('" . $role . "', help_articles.roles) > 0)", null, false);
        }
        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $this->db->group_start();
            $this->db->like('help_articles.title', $search);
            $this->db->or_like('help_articles.summary', $search);
            $this->db->or_like('help_articles.keywords', $search);
            $this->db->or_like('help_articles.content', $search);
            $this->db->group_end();
        }

        $this->db->order_by('help_articles.is_featured', 'desc');
        $this->db->order_by('help_categories.sort_order', 'asc');
        $this->db->order_by('help_articles.sort_order', 'asc');
        $this->db->order_by('help_articles.title', 'asc');
        return $this->db->get()->result_array();
    }

    public function getArticleBySlug($slug, $role = 'all')
    {
        $rows = $this->getArticles(array('role' => $role, 'include_inactive' => false));
        foreach ($rows as $row) {
            if ($row['slug'] === $slug) {
                return $row;
            }
        }
        return array();
    }

    public function getArticle($id)
    {
        $this->db->select('help_articles.*, help_categories.name AS category_name');
        $this->db->from('help_articles');
        $this->db->join('help_categories', 'help_categories.id = help_articles.category_id', 'left');
        $this->db->where('help_articles.id', (int) $id);
        return $this->db->get()->row_array();
    }

    public function saveArticle($data)
    {
        if (!empty($data['id'])) {
            $id = (int) $data['id'];
            unset($data['id']);
            $data['updated_at'] = date('Y-m-d H:i:s');
            $this->db->where('id', $id)->update('help_articles', $data);
            return $id;
        }

        unset($data['id']);
        $this->db->insert('help_articles', $data);
        return $this->db->insert_id();
    }

    public function articleSlugExists($slug, $exclude_id = 0)
    {
        $this->db->where('slug', $slug);
        if ($exclude_id > 0) {
            $this->db->where('id !=', (int) $exclude_id);
        }
        return $this->db->count_all_results('help_articles') > 0;
    }

    public function deleteArticle($id)
    {
        $this->db->trans_start();
        $this->db->where('article_id', (int) $id)->delete('help_user_progress');
        $this->db->where('id', (int) $id)->delete('help_articles');
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function getProgressMap($staff_id)
    {
        $rows = $this->db->get_where('help_user_progress', array('staff_id' => (int) $staff_id, 'is_completed' => 1))->result_array();
        $map = array();
        foreach ($rows as $row) {
            $map[$row['article_id']] = true;
        }
        return $map;
    }

    public function toggleProgress($staff_id, $article_id)
    {
        $where = array('staff_id' => (int) $staff_id, 'article_id' => (int) $article_id);
        $row = $this->db->get_where('help_user_progress', $where)->row_array();
        $completed = empty($row) || empty($row['is_completed']) ? 1 : 0;
        $data = array(
            'is_completed' => $completed,
            'completed_at' => $completed ? date('Y-m-d H:i:s') : null,
            'updated_at'   => date('Y-m-d H:i:s'),
        );
        if (!empty($row)) {
            $this->db->where('id', $row['id'])->update('help_user_progress', $data);
        } else {
            $this->db->insert('help_user_progress', array_merge($where, $data));
        }
        return (bool) $completed;
    }

    public function getContextArticles($path, $role)
    {
        $articles = $this->getArticles(array('role' => $role));
        $matches = array();
        foreach ($articles as $article) {
            $patterns = preg_split('/[\r\n,]+/', (string) $article['screen_paths']);
            foreach ($patterns as $pattern) {
                $pattern = trim($pattern, " /\t\n\r\0\x0B");
                if ($pattern !== '' && $this->pathMatches($path, $pattern)) {
                    $matches[] = $article;
                    break;
                }
            }
        }
        return array_slice($matches, 0, 8);
    }

    private function pathMatches($path, $pattern)
    {
        $path = trim($path, '/');
        $pattern = trim($pattern, '/');
        $regex = preg_quote($pattern, '#');
        $regex = str_replace('\\*', '.*', $regex);
        return (bool) preg_match('#^' . $regex . '$#i', $path);
    }
}
