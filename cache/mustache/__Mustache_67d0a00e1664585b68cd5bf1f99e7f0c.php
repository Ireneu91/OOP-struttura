<?php

class __Mustache_67d0a00e1664585b68cd5bf1f99e7f0c extends \Mustache\Template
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
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <div class="fascia_colorata">
';
        $buffer .= $indent . '        <h3>';
        $value = $this->resolveValue($context->find('titolo_paragrafo'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '</h3>
';
        $buffer .= $indent . '        <p><strong><em>';
        $value = $this->resolveValue($context->find('gare'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '</em></strong></p>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <div id="container">
';
        $buffer .= $indent . '    <p class="mb-4 text-primary text-uppercase fw-bold"><strong>Riepilogo medagliere:</strong></p>
';
        $buffer .= $indent . '    <table id="riepilogo" class="table table-dark table-striped">
';
        $buffer .= $indent . '        <thead>
';
        $buffer .= $indent . '            <tr>
';
        $buffer .= $indent . '                <th>Squadra</th>
';
        $buffer .= $indent . '                <th>🏅 Totale</th>
';
        $buffer .= $indent . '                <th>🥇 Oro</th>
';
        $buffer .= $indent . '                <th>🥈 Argento</th>
';
        $buffer .= $indent . '                <th>🥉 Bronzo</th>
';
        $buffer .= $indent . '            </tr>
';
        $buffer .= $indent . '        </thead>
';
        $buffer .= $indent . '        <tbody>
';
        $buffer .= $indent . '                <tr>
';
        $buffer .= $indent . '                </tr>
';
        $buffer .= $indent . '        </tbody>
';
        $buffer .= $indent . '    </table>
';
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '</main>';

        return $buffer;
    }
}
