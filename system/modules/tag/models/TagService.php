<?php

class TagService extends DbService
{

    /**
     * Gets tag by ID
     *
     * @param int $id
     * @return Tag
     */
    public function getTag($id)
    {
        return $this->getObject("Tag", $id);
    }

    /**
     * Gets all current tags
     *
     * @return Tag[]
     */
    public function getTags()
    {
        return $this->getObjects('Tag', ['is_deleted' => 0]);
    }

    /**
     * Gets paginated tags with sorting
     *
     * @param int $page
     * @param int $page_size
     * @param string $sort
     * @param string $sort_direction
     * @return Tag[]
     */
    public function getTagsPaginated(int $page = 1, int $page_size = 20, string $sort = 'tag.tag', string $sort_direction = 'asc'): array
    {
        $query = $this->_db->get('tag')->where('is_deleted', 0)->orderBy("$sort $sort_direction")->paginate($page, $page_size);

        return $this->getObjectsFromRows('Tag', $query->fetchAll());
    }

    /**
     * Gets total count of tags
     *
     * @return int
     */
    public function getTagsCount(): int
    {
        return $this->_db->get('tag')->where('is_deleted', 0)->count();
    }

    // public function getTagsByObjects(array $objects): array
    // {
    //     if (empty($objects)) {
    //         return [];
    //     }

    //     $query = $this->_db->get('tag')->leftJoin('tag_assign on tag.id = tag_assign.tag_id')
    //             ->where('object_class', get_class($object))->and('object_id', $object->id)
    //             ->and('tag.is_deleted', 0)->and('tag_assign.is_deleted', 0)->fetchAll();

    //     return $this->getObjectsFromRows('Tag', $query);
    // }

    /**
     * Returns tags linked to an object
     *
     * @param DbObject $object
     * @return array<Tag>
     */
    public function getTagsByObject(DbObject $object)
    {
        if (!empty($object->id)) {
            $query = $this->_db->get('tag')->leftJoin('tag_assign on tag.id = tag_assign.tag_id')
                ->where('object_class', get_class($object))->and('object_id', $object->id)
                ->and('tag.is_deleted', 0)->and('tag_assign.is_deleted', 0)->fetchAll();

            return $this->getObjectsFromRows('Tag', $query);
        }
        return [];
    }

    public function objectHasTag(DbObject $object, string $tag): bool
    {
        $query = $this->_db->get('tag')->leftJoin('tag_assign on tag.id = tag_assign.tag_id')
            ->where('object_class', get_class($object))->and('object_id', $object->id)
            ->and('tag.tag', $tag)
            ->and('tag.is_deleted', 0)->and('tag_assign.is_deleted', 0);
        return $query->count() > 0;
    }

    /**
     * Returns all tags associated with a given class
     *
     * @param String $object_class
     * @return array<Tag>
     */
    public function getTagsByObjectClass($object_class)
    {
        $query = $this->_db->get('tag')->leftJoin('tag_assign on tag.id = tag_assign.tag_id')
            ->where('object_class', $object_class)
            ->and('tag.is_deleted', 0)->and('tag_assign.is_deleted', 0)->orderBy('tag ASC')->fetchAll();
        return $this->getObjectsFromRows('Tag', $query);
    }

    public function getAllTags($returnObjects = false)
    {
        //Loads a list of all tags that were ever created

        return !!$returnObjects ? $this->getObjects('Tag', ['is_deleted' => 0]) : $this->_db->get('tag')->where('is_deleted', 0)->orderBy('tag ASC')->fetchAll();
    }

    public function getSuggestedTags(DbObject $object): array
    {
        $suggested_tags = array_filter($this->w->callHook('tag', 'suggested_tags_' . get_class($object), $object) ?? []);
        if (!empty($suggested_tags)) {
            return array_merge(...$suggested_tags);
        }
        return $this->getTagsByObjectClass(get_class($object)) ?? [];
    }

    public function navigation(Web $w, $title = null, $nav = null)
    {
        if ($title) {
            $w->ctx("title", $title);
        }

        $nav = $nav ? $nav : [];

        if (AuthService::getInstance($w)->loggedIn() && AuthService::getInstance($this->w)->user()->hasRole('tag_admin')) {
            $w->menuLink("tag/admin", "Tag Admin", $nav);
        }
        $w->ctx("navigation", $nav);
        return $nav;
    }

    public function navList(): array
    {
        if (AuthService::getInstance($this->w)->user()->hasRole('tag_admin')) {
            return [
                new MenuLinkStruct("Tag Admin", "tag/admin"),
            ];
        }
        return [];
    }
}
