<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Student_photo
{
    public function url($stored_path, $admission_no = '')
    {
        $candidates = $this->candidates($stored_path, $admission_no);
        return $candidates[0];
    }

    public function candidates($stored_path, $admission_no = '')
    {
        $urls = array();
        $admission_no = preg_replace('/[^A-Za-z0-9_-]/', '', trim((string) $admission_no));
        foreach ($this->findAdmissionPhotos($admission_no) as $admission_photo) {
            $urls[] = base_url($admission_photo);
        }

        $stored_path = trim((string) $stored_path);
        if ($stored_path !== '') {
            if (preg_match('~^https?://~i', $stored_path)) {
                $urls[] = $stored_path;
            } else {
                $relative = str_replace('\\', '/', rawurldecode($stored_path));
                $relative = preg_replace('~^\./+~', '', ltrim($relative, '/'));
                if ($this->isSafeStudentImagePath($relative)) {
                    $urls[] = base_url($relative);
                } elseif (strpos($relative, '/') === false && $this->hasImageExtension($relative)) {
                    $urls[] = base_url('uploads/student_images/' . $relative);
                }
            }
        }

        $urls[] = base_url('uploads/student_images/no_image.png');
        return array_values(array_unique($urls));
    }

    private function findAdmissionPhotos($admission_no)
    {
        if ($admission_no === '') {
            return array();
        }

        $directory = FCPATH . 'uploads/student_images/';
        if (!is_dir($directory)) {
            return array();
        }

        $matches = array();
        foreach (scandir($directory) as $filename) {
            $path = $directory . $filename;
            $info = pathinfo($filename);
            if (!is_file($path)
                || !isset($info['filename'], $info['extension'])
                || strcasecmp($info['filename'], $admission_no) !== 0
                || !$this->hasImageExtension($filename)
                || !$this->isUsableLocalImage($path)) {
                continue;
            }
            $matches[] = array(
                'path' => 'uploads/student_images/' . $filename,
                'modified' => (int) filemtime($path),
            );
        }

        usort($matches, function ($left, $right) {
            return $right['modified'] <=> $left['modified'];
        });
        return array_column($matches, 'path');
    }

    private function isUsableLocalImage($path)
    {
        return is_readable($path)
            && filesize($path) > 0
            && @getimagesize($path) !== false;
    }

    private function isSafeStudentImagePath($relative)
    {
        return strpos($relative, '..') === false
            && strpos($relative, 'uploads/student_images/') === 0
            && $this->hasImageExtension($relative);
    }

    private function hasImageExtension($path)
    {
        return (bool) preg_match('/\.(?:jpe?g|jfif|png|gif|webp|bmp|avif)$/i', $path);
    }
}
