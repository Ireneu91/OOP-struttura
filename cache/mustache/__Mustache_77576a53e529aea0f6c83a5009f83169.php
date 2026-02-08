<?php

class __Mustache_77576a53e529aea0f6c83a5009f83169 extends \Mustache\Template
{
    private $lambdaHelper;
    protected $strictCallables = true;

    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $this->lambdaHelper = new \Mustache\LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '<nav class="navbar navbar-expand-lg bg-body-tertiary">
';
        $buffer .= $indent . '  <div class="container-fluid">
';
        $value = $context->find('brand');
        $buffer .= $this->section17974e7fdf5e682c288fa3bebc5a8b75($context, $indent, $value);
        $buffer .= $indent . '    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
';
        $buffer .= $indent . '      <span class="navbar-toggler-icon"></span>
';
        $buffer .= $indent . '    </button>
';
        $buffer .= $indent . '    <div class="collapse navbar-collapse" id="navbarSupportedContent">
';
        $buffer .= $indent . '      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
';
        $value = $context->find('items');
        $buffer .= $this->section9373c610396d9b9170c42d4b597b4eef($context, $indent, $value);
        $buffer .= $indent . '      </ul>      
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '  </div>
';
        $buffer .= $indent . '</nav>';

        return $buffer;
    }

    private function section17974e7fdf5e682c288fa3bebc5a8b75(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
    <a class="navbar-brand" href="{{href}}">{{title}}</a>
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
                
                $buffer .= $indent . '    <a class="navbar-brand" href="';
                $value = $this->resolveValue($context->find('href'), $context);
                $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                $buffer .= '">';
                $value = $this->resolveValue($context->find('title'), $context);
                $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                $buffer .= '</a>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section6dabfc6e3de0f7ff4baa136bb16e58d0(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = 'aria-current="page"';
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
                
                $buffer .= 'aria-current="page"';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section6e5379c92ccbe84e65fd8504d099e38f(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
                <li><hr class="dropdown-divider"></li>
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
                
                $buffer .= $indent . '                <li><hr class="dropdown-divider"></li>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionFb555d836d8fbee070950e994212bcf1(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
            {{^isDivider}}
                <li><a class="dropdown-item" href="{{href}}">{{title}}</a></li>
            {{/isDivider}}
            {{#isDivider}}
                <li><hr class="dropdown-divider"></li>
            {{/isDivider}}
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
                
                $value = $context->find('isDivider');
                if (empty($value)) {
                    
                    $buffer .= $indent . '                <li><a class="dropdown-item" href="';
                    $value = $this->resolveValue($context->find('href'), $context);
                    $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                    $buffer .= '">';
                    $value = $this->resolveValue($context->find('title'), $context);
                    $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                    $buffer .= '</a></li>
';
                }
                $value = $context->find('isDivider');
                $buffer .= $this->section6e5379c92ccbe84e65fd8504d099e38f($context, $indent, $value);
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section17387fe2da4d06571cdbc04c76f0714a(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="{{href}}" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            {{title}}
          </a>
          <ul class="dropdown-menu">
            {{#childs}}
            {{^isDivider}}
                <li><a class="dropdown-item" href="{{href}}">{{title}}</a></li>
            {{/isDivider}}
            {{#isDivider}}
                <li><hr class="dropdown-divider"></li>
            {{/isDivider}}
            {{/childs}}
          </ul>
        </li>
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
                
                $buffer .= $indent . '        <li class="nav-item dropdown">
';
                $buffer .= $indent . '          <a class="nav-link dropdown-toggle" href="';
                $value = $this->resolveValue($context->find('href'), $context);
                $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                $buffer .= '" role="button" data-bs-toggle="dropdown" aria-expanded="false">
';
                $buffer .= $indent . '            ';
                $value = $this->resolveValue($context->find('title'), $context);
                $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                $buffer .= '
';
                $buffer .= $indent . '          </a>
';
                $buffer .= $indent . '          <ul class="dropdown-menu">
';
                $value = $context->find('childs');
                $buffer .= $this->sectionFb555d836d8fbee070950e994212bcf1($context, $indent, $value);
                $buffer .= $indent . '          </ul>
';
                $buffer .= $indent . '        </li>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section9373c610396d9b9170c42d4b597b4eef(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
        {{^hasChilds}}
        <li class="nav-item">
          <a class="nav-link {{active}}" {{#active}}aria-current="page"{{/active}} href="{{href}}">{{title}}</a>
        </li>
        {{/hasChilds}}
        {{#hasChilds}}
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="{{href}}" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            {{title}}
          </a>
          <ul class="dropdown-menu">
            {{#childs}}
            {{^isDivider}}
                <li><a class="dropdown-item" href="{{href}}">{{title}}</a></li>
            {{/isDivider}}
            {{#isDivider}}
                <li><hr class="dropdown-divider"></li>
            {{/isDivider}}
            {{/childs}}
          </ul>
        </li>
        {{/hasChilds}}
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
                
                $value = $context->find('hasChilds');
                if (empty($value)) {
                    
                    $buffer .= $indent . '        <li class="nav-item">
';
                    $buffer .= $indent . '          <a class="nav-link ';
                    $value = $this->resolveValue($context->find('active'), $context);
                    $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                    $buffer .= '" ';
                    $value = $context->find('active');
                    $buffer .= $this->section6dabfc6e3de0f7ff4baa136bb16e58d0($context, $indent, $value);
                    $buffer .= ' href="';
                    $value = $this->resolveValue($context->find('href'), $context);
                    $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                    $buffer .= '">';
                    $value = $this->resolveValue($context->find('title'), $context);
                    $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                    $buffer .= '</a>
';
                    $buffer .= $indent . '        </li>
';
                }
                $value = $context->find('hasChilds');
                $buffer .= $this->section17387fe2da4d06571cdbc04c76f0714a($context, $indent, $value);
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
