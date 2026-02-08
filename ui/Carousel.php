<?php

class Carousel extends PageElement
{  
   
    function __construct($template="ui/carousel", $data = [])
    {
        parent::__construct($template,$data);
        $this->data['images']=[];
    }
   // function addImage(CarouselImage $img)
    function addImage($src, $alt, $active=false){

        $this->data['images'][]=["src"=>$src,"alt"=>$alt,"active"=>$active];
                
    }
}