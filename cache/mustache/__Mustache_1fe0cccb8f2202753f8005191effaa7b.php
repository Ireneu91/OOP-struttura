<?php

class __Mustache_1fe0cccb8f2202753f8005191effaa7b extends \Mustache\Template
{
    protected $strictCallables = true;
    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $buffer = '';

        $buffer .= $indent . '<footer>
';
        $buffer .= $indent . '    <p>Creato da <em>';
        $value = $this->resolveValue($context->find('testo_footer'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '</em></p>
';
        $buffer .= $indent . '</footer>';

        return $buffer;
    }
}
