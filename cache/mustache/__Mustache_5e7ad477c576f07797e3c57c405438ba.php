<?php

class __Mustache_5e7ad477c576f07797e3c57c405438ba extends \Mustache\Template
{
    private $lambdaHelper;
    protected $strictCallables = true;

    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $this->lambdaHelper = new \Mustache\LambdaHelper($this->mustache, $context);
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
        $buffer .= $indent . '    <p class="mb-3 text-primary text-uppercase fw-bold"><strong>Riepilogo medagliere:</strong></p>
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
        $value = $context->find('rank');
        $buffer .= $this->sectionD4a73bdc921b15472739a791fa636853($context, $indent, $value);
        $buffer .= $indent . '        </tbody>
';
        $buffer .= $indent . '    </table>
';
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '</main>';

        return $buffer;
    }

    private function sectionD4a73bdc921b15472739a791fa636853(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
                <tr>
                    <td>{{squadra}}</td>
                    <td>{{classifica}}</td>
                    <td>{{ori}}</td>
                    <td>{{argenti}}</td>
                    <td>{{bronzi}}</td>
                </tr>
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
                
                $buffer .= $indent . '                <tr>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('squadra'), $context);
                $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('classifica'), $context);
                $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('ori'), $context);
                $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('argenti'), $context);
                $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('bronzi'), $context);
                $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
                $buffer .= '</td>
';
                $buffer .= $indent . '                </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
