<?php

class PageContainer extends PageElement{

    function __construct($template, $data = [])
    {
        parent::__construct($template,$data);
    }

    public function add($key, $content):PageContainer{
        $this->data[$key][] = $content;
        return $this;
    }
}