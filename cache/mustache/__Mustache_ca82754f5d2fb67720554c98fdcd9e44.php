<?php

class __Mustache_ca82754f5d2fb67720554c98fdcd9e44 extends \Mustache\Template
{
    private $lambdaHelper;
    protected $strictCallables = true;

    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $this->lambdaHelper = new \Mustache\LambdaHelper($this->mustache, $context);
        $buffer = '';

        $value = $context->findDot('Success.0', true);
        $buffer .= $this->section75697955f30e9010e1d336d2e82f1a39($context, $indent, $value);
        $buffer .= $indent . '
';
        $value = $context->findDot('Error.0', true);
        $buffer .= $this->sectionCd9a667549fa20e59217ffb9c9ebfd71($context, $indent, $value);
        $buffer .= $indent . '
';
        $value = $context->findDot('Info.0', true);
        $buffer .= $this->sectionFf94703b947d9f373186ec15b660e5af($context, $indent, $value);

        return $buffer;
    }

    private function section7e48d325337a782315b7ab9f92aca0a6(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '{{{.}}}<br>';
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
                
                $value = $this->resolveValue($context->last(), $context);
                $buffer .= $indent . ($value === null ? '' : $value);
                $buffer .= '<br>';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section75697955f30e9010e1d336d2e82f1a39(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
<div class="alert alert-success alert-dismissible fade show" role="alert">
{{#Success}}{{{.}}}<br>{{/Success}}
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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
                
                $buffer .= $indent . '<div class="alert alert-success alert-dismissible fade show" role="alert">
';
                $value = $context->find('Success');
                $buffer .= $this->section7e48d325337a782315b7ab9f92aca0a6($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
';
                $buffer .= $indent . '</div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionCd9a667549fa20e59217ffb9c9ebfd71(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
<div class="alert alert-danger alert-dismissible fade show" role="alert">
{{#Error}}{{{.}}}<br>{{/Error}}
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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
                
                $buffer .= $indent . '<div class="alert alert-danger alert-dismissible fade show" role="alert">
';
                $value = $context->find('Error');
                $buffer .= $this->section7e48d325337a782315b7ab9f92aca0a6($context, $indent, $value);
                $buffer .= $indent . '
';
                $buffer .= $indent . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
';
                $buffer .= $indent . '</div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionFf94703b947d9f373186ec15b660e5af(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
<div class="alert alert-info alert-dismissible fade show" role="alert">
{{#Info}}{{{.}}}<br>{{/Info}}
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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
                
                $buffer .= $indent . '<div class="alert alert-info alert-dismissible fade show" role="alert">
';
                $value = $context->find('Info');
                $buffer .= $this->section7e48d325337a782315b7ab9f92aca0a6($context, $indent, $value);
                $buffer .= $indent . '
';
                $buffer .= $indent . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
';
                $buffer .= $indent . '</div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
