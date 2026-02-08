<?php

class __Mustache_e0f68d4b555a7e96153e3368d987b895 extends \Mustache\Template
{
    private $lambdaHelper;
    protected $strictCallables = true;

    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $this->lambdaHelper = new \Mustache\LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '<div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
';
        $buffer .= $indent . '  <div class="carousel-inner">
';
        $value = $context->find('images');
        $buffer .= $this->sectionFa92c59975a08e5f0ebab348365739f1($context, $indent, $value);
        $buffer .= $indent . '  </div>
';
        $buffer .= $indent . '   <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
';
        $buffer .= $indent . '    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
';
        $buffer .= $indent . '    <span class="visually-hidden">Previous</span>
';
        $buffer .= $indent . '  </button>
';
        $buffer .= $indent . '  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
';
        $buffer .= $indent . '    <span class="carousel-control-next-icon" aria-hidden="true"></span>
';
        $buffer .= $indent . '    <span class="visually-hidden">Next</span>
';
        $buffer .= $indent . '  </button>
';
        $buffer .= $indent . '</div>';

        return $buffer;
    }

    private function sectionFa92c59975a08e5f0ebab348365739f1(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
    <div class="carousel-item {{active}}">
      <img class="d-block w-100" src="{{src}}" alt="{{alt}}">
    </div>
    ';
            $value = call_user_func($value, $source, $this->lambdaHelper);
    
            if ($value instanceof \Mustache\RenderedString) {
                return $value->getValue();
            }
    
            if (is_string($value)) {
                if (strpos($value, '{{') === false) {
                    return $value;
                }
    
                return $this->mustache
                    ->loadLambda($value)
                    ->renderInternal($context);
            }
        }
    
        if (!empty($value)) {
            $values = $this->isIterable($value) ? $value : [$value];
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '    <div class="carousel-item ';
                $value = $this->resolveValue($context->find('active'), $context);
                $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                $buffer .= '">
';
                $buffer .= $indent . '      <img class="d-block w-100" src="';
                $value = $this->resolveValue($context->find('src'), $context);
                $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                $buffer .= '" alt="';
                $value = $this->resolveValue($context->find('alt'), $context);
                $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                $buffer .= '">
';
                $buffer .= $indent . '    </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
