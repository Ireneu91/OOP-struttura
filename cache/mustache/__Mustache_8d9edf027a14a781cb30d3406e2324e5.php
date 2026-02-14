<?php

class __Mustache_8d9edf027a14a781cb30d3406e2324e5 extends \Mustache\Template
{
    protected $strictCallables = true;
    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $buffer = '';

        $buffer .= $indent . '<div id="container">
';
        $buffer .= $indent . '    <h3 class="my-4">Riepilogo:</h3>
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
        $buffer .= $indent . '</div>';

        return $buffer;
    }
}
