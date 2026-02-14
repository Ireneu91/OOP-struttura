<?php

class __Mustache_5653153cee63cb476045d6f11e241876 extends \Mustache\Template
{
    private $lambdaHelper;
    protected $strictCallables = true;

    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $this->lambdaHelper = new \Mustache\LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '<?php
';
        $buffer .= $indent . '/* 
';
        $buffer .= $indent . '*  ClassName: ';
        $value = $this->resolveValue($context->find('classname'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '
';
        $buffer .= $indent . '*  Generated: ';
        $value = $this->resolveValue($context->find('date'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '
';
        $buffer .= $indent . '*  Author: ';
        $value = $this->resolveValue($context->find('author'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '
';
        $buffer .= $indent . '*  Table: ';
        $value = $this->resolveValue($context->find('table'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '
';
        $buffer .= $indent . '*  Database: ';
        $value = $this->resolveValue($context->find('database'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '
';
        $buffer .= $indent . '*/
';
        $buffer .= $indent . '
';
        $buffer .= $indent . 'define("';
        $value = $this->resolveValue($context->find('macro'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '_TABLE","';
        $value = $this->resolveValue($context->find('table'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '");
';
        $buffer .= $indent . '
';
        $buffer .= $indent . 'class ';
        $value = $this->resolveValue($context->find('classname'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= ' extends DBObject
';
        $buffer .= $indent . '{
';
        $value = $context->find('attributes');
        $buffer .= $this->sectionE4851b63310147d2e8899ada3b7b4952($context, $indent, $value);
        $buffer .= $indent . '
';
        $buffer .= $indent . '	// Class Constructor
';
        $buffer .= $indent . '	public function __construct() {
';
        $buffer .= $indent . '		parent::__construct(';
        $value = $this->resolveValue($context->find('macro'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '_TABLE);
';
        $buffer .= $indent . '        $this->primaryKey="';
        $value = $this->resolveValue($context->find('pk'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '";
';
        $buffer .= $indent . '		return $this;
';
        $buffer .= $indent . '	}
';
        $buffer .= $indent . '	//Getter methods
';
        $value = $context->find('attributes');
        $buffer .= $this->section35896897fe2acca33de5cf45ebe824f8($context, $indent, $value);
        $buffer .= $indent . '
';
        $buffer .= $indent . '	//Setter methods
';
        $value = $context->find('attributes');
        $buffer .= $this->sectionD28006b941f030cf97346ac02db49c45($context, $indent, $value);
        $buffer .= $indent . '}';

        return $buffer;
    }

    private function sectionE4851b63310147d2e8899ada3b7b4952(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
	protected ${{name}};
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
                
                $buffer .= $indent . '	protected $';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                $buffer .= ';
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section35896897fe2acca33de5cf45ebe824f8(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
	function get{{name}}(){
		return $this->{{name}};
	}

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
                
                $buffer .= $indent . '	function get';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                $buffer .= '(){
';
                $buffer .= $indent . '		return $this->';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                $buffer .= ';
';
                $buffer .= $indent . '	}
';
                $buffer .= $indent . '
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD28006b941f030cf97346ac02db49c45(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
	function set{{name}}($value){
		$this->{{name}}=$value;
	}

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
                
                $buffer .= $indent . '	function set';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                $buffer .= '($value){
';
                $buffer .= $indent . '		$this->';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                $buffer .= '=$value;
';
                $buffer .= $indent . '	}
';
                $buffer .= $indent . '
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
