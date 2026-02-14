<?php

class __Mustache_5aaa9b8457bd6959dbd978e15b6099ad extends \Mustache\Template
{
    protected $strictCallables = true;
    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $buffer = '';

        $buffer .= $indent . '<main id="container">
';
        $buffer .= $indent . '    <div id="riga" class="row text-center">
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
        $buffer .= '</p>
';
        $buffer .= $indent . '        <h3>';
        $value = $this->resolveValue($context->find('titolo_paragrafo'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '</h3>
';
        $buffer .= $indent . '        <p><strong>';
        $value = $this->resolveValue($context->find('gare'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '</strong></p>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</main>';

        return $buffer;
    }
}
