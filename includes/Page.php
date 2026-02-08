<?php

class Page extends PageContainer{
    
    function __construct($template="index.mst", $data = [])
    {
        parent::__construct($template,$data);
        $this->data['title']="Noname";
        $this->data['baseUrl']=BASE_PATH."/";
    }

    public function setTitle($title):Page{
        $this->data['title']=$title;
        return $this;
    }

    public function getTitle(){
        return $this->data['title'];
    }


}