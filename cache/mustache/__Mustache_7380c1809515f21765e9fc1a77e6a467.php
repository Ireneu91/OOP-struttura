<?php

class __Mustache_7380c1809515f21765e9fc1a77e6a467 extends \Mustache\Template
{
    protected $strictCallables = true;
    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $buffer = '';

        $buffer .= $indent . '<main id="container t-center">
';
        $buffer .= $indent . '    <div id="riga" class="row">
';
        $buffer .= $indent . '        <h1>';
        $value = $this->resolveValue($context->find('titolo_pagina'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '</h1>
';
        $buffer .= $indent . '        <h2>';
        $value = $this->resolveValue($context->find('sottotitolo'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '</h2>
';
        $buffer .= $indent . '        <p>';
        $value = $this->resolveValue($context->find('descrizione'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '
';
        $buffer .= $indent . '        </p>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</main>';

        return $buffer;
    }
}
