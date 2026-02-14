<?php

class __Mustache_af8ae6393a7061da548227383e2baf65 extends \Mustache\Template
{
    protected $strictCallables = true;
    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $buffer = '';

        $buffer .= $indent . '<main>
';
        $buffer .= $indent . '    <div id="container" class="row text-center">
';
        $buffer .= $indent . '        <h1 class="mt-4">';
        $value = $this->resolveValue($context->find('titolo_pagina'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '</h1>
';
        $buffer .= $indent . '        <h2 class="text-primary"><strong>';
        $value = $this->resolveValue($context->find('sottotitolo'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '</strong></h2>
';
        $buffer .= $indent . '        <p>';
        $value = $this->resolveValue($context->find('descrizione'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '</p>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</main>';

        return $buffer;
    }
}
