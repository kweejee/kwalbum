<?php defined('SYSPATH') or die('No direct script access.');

/**
 * @author Tim Redmond
 * @since Sep 1, 2009
 */
class Controller_Browse extends Controller_Kwalbum
{
    /**
     * @throws Exception
     */
    public function before(): void
    {
        parent::before();

        $controller = $this->request->controller();
        $action = $this->request->action();
        $this->template->set_global('kwalbum_browse_path', $action != 'index' ? "/~browse/{$action}" : '');
        if ($this->in_edit_mode && !empty($_POST['kwalbum_mass_check'])) {
            if (!empty($_POST['loc'])) {
                $location = $_POST['loc'];
            }
            if (!empty($_POST['vis'])) {
                $visibility = Kwalbum_ItemAdder::get_visibility($this->user);
            }
            if (!empty($_POST['tags_add'])) {
                $tags_to_add = explode(',', $_POST['tags_add']);
            }
            if (!empty($_POST['tags_rem'])) {
                $tags_to_remove = explode(',', $_POST['tags_rem']);
            }
            if (!empty($_POST['persons_add'])) {
                $persons_to_add = explode(',', $_POST['persons_add']);
            }
            if (!empty($_POST['persons_rem'])) {
                $persons_to_remove = explode(',', $_POST['persons_rem']);
            }
            foreach ($_POST['kwalbum_mass_check'] as $item_id) {
                $item = new Model_Kwalbum_Item($item_id);
                if (isset($location)) {
                    $item->location = $location;
                }
                if (isset($visibility)) {
                    $item->hide_level = $visibility;
                }
                if (!empty($tags_to_add)) {
                    $item->add_tags($tags_to_add);
                }
                if (!empty($tags_to_remove)) {
                    $item->remove_tags($tags_to_remove);
                }

                if (!empty($persons_to_add)) {
                    $item->add_persons($persons_to_add);
                }
                if (!empty($persons_to_remove)) {
                    $item->remove_persons($persons_to_remove);
                }
                $item->save();
            }
        }
    }

    public function action_index(): void
    {
        if ($this->request->uri() == 'kwalbum' and
            !($this->location or $this->date or count($this->tags) > 0)
        ) {
            $this->template->content = new View('kwalbum/index');
            return;
        }

        //echo $this->request->route->uri(array('tags' => 'a,b', 'location' => 'd'));
        $view = new View('kwalbum/browse/index');
        $view->items = Model_Kwalbum_Item::get_thumbnails($this->page_number, $this->in_edit_mode);
        $this->template->content = $view;
        $this->template->title = 'browsing';
    }

    public function action_comments(): void
    {
        $view = new View('kwalbum/browse/comments');
        Model_Kwalbum_Comment::set_sort_field('create');
        Model_Kwalbum_Comment::set_sort_direction('DESC');
        $view->items = Model_Kwalbum_Comment::get_thumbnails($this->page_number);
        $this->template->content = $view;
        $this->template->title = 'browsing newest comments';

    }

    public function action_popular(): void
    {
        $view = new View('kwalbum/browse/popular');
        Model_Kwalbum_Item::set_sort_field('count');
        Model_Kwalbum_Item::set_sort_direction('DESC');
        $view->items = Model_Kwalbum_Item::get_thumbnails($this->page_number, $this->in_edit_mode);
        $this->template->content = $view;
        $this->template->title = 'browsing most popular';
    }

    public function action_public(): void
    {
        $view = new View('kwalbum/browse/index');
        Model_Kwalbum_Item::append_where('hide_level', 0);
        $this->recalculate_global_page_vars();
        $view->items = Model_Kwalbum_Item::get_thumbnails($this->page_number, $this->in_edit_mode);
        $this->template->content = $view;
        $this->template->title = 'browsing public permissioned';
    }

    public function action_member(): void
    {
        if (1 > $this->user->permission_level) {
            throw new HTTP_Exception_404();
        }
        $view = new View('kwalbum/browse/index');
        Model_Kwalbum_Item::append_where('hide_level', 1);
        $this->recalculate_global_page_vars();
        $view->items = Model_Kwalbum_Item::get_thumbnails($this->page_number, $this->in_edit_mode);
        $this->template->content = $view;
        $this->template->title = 'browsing member permissioned';
    }

    public function action_private(): void
    {
        $this->action_privileged();
    }

    public function action_privileged(): void
    {
        if (2 > $this->user->permission_level) {
            throw new HTTP_Exception_404();
        }
        $view = new View('kwalbum/browse/index');
        Model_Kwalbum_Item::append_where('hide_level', 2);
        $this->recalculate_global_page_vars();
        $this->total_items = Model_Kwalbum_Item::get_total_items();
        $this->total_pages = Model_Kwalbum_Item::get_page_number($this->total_items, $this->in_edit_mode);
        $view->items = Model_Kwalbum_Item::get_thumbnails($this->page_number, $this->in_edit_mode);
        $this->template->content = $view;
        $this->template->title = 'browsing privileged permissioned';
    }

    public function action_contributor(): void
    {
        if (3 > $this->user->permission_level) {
            throw new HTTP_Exception_404();
        }
        $view = new View('kwalbum/browse/index');
        Model_Kwalbum_Item::append_where('hide_level', 3);
        $this->recalculate_global_page_vars();
        $view->items = Model_Kwalbum_Item::get_thumbnails($this->page_number, $this->in_edit_mode);
        $this->template->content = $view;
        $this->template->title = 'browsing contributor permissioned';
    }

    public function action_editor(): void
    {
        if (5 > $this->user->permission_level) {
            throw new HTTP_Exception_404();
        }
        $view = new View('kwalbum/browse/index');
        Model_Kwalbum_Item::append_where('hide_level', 4);
        $this->recalculate_global_page_vars();
        $view->items = Model_Kwalbum_Item::get_thumbnails($this->page_number, $this->in_edit_mode);
        $this->template->content = $view;
        $this->template->title = 'browsing editor permissioned';
    }

    public function action_admin(): void
    {
        if (5 > $this->user->permission_level) {
            throw new HTTP_Exception_404();
        }
        $view = new View('kwalbum/browse/index');
        Model_Kwalbum_Item::append_where('hide_level', 5);
        $this->recalculate_global_page_vars();
        $view->items = Model_Kwalbum_Item::get_thumbnails($this->page_number, $this->in_edit_mode);
        $this->template->content = $view;
        $this->template->title = 'browsing admin permissioned';
    }
}
