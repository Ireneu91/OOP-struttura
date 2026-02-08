<?php

class __Mustache_405f26150eeaa20b55a1accb458cad04 extends \Mustache\Template
{
    private $lambdaHelper;
    protected $strictCallables = true;

    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $this->lambdaHelper = new \Mustache\LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '<b>Codice</b>: ';
        $value = $this->resolveValue($context->find('getCodice'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '<br>
';
        $buffer .= $indent . 'Descrizione: ';
        $value = $this->resolveValue($context->find('getDescrizione'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '<br>
';
        $buffer .= $indent . '
';
        $value = $context->find('getMateriale');
        $buffer .= $this->section3a66d45345baf502a47cfeb3f218397f($context, $indent, $value);
        $buffer .= $indent . '
';
        $value = $context->find('getDataScadenza');
        $buffer .= $this->section0c0983308bbc391536fb1d262d9217db($context, $indent, $value);
        $buffer .= $indent . '
';
        $buffer .= $indent . 'Prezzo: € ';
        $value = $this->resolveValue($context->find('getPrezzo'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '<br>
';
        $buffer .= $indent . 'Prezzo scontato: € ';
        $value = $this->resolveValue($context->find('applicaSconto'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '<br><br>';

        return $buffer;
    }

    private function section3a66d45345baf502a47cfeb3f218397f(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
Materiale: {{getMateriale}}<br>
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
                
                $buffer .= $indent . 'Materiale: ';
                $value = $this->resolveValue($context->find('getMateriale'), $context);
                $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                $buffer .= '<br>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section0c0983308bbc391536fb1d262d9217db(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
Data Scadenza: {{getDataScadenza}}<br>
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
                
                $buffer .= $indent . 'Data Scadenza: ';
                $value = $this->resolveValue($context->find('getDataScadenza'), $context);
                $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                $buffer .= '<br>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
