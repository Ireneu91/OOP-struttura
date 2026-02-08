<?php

class __Mustache_a7135daba5d6cf620b9c34575187e68f extends \Mustache\Template
{
    protected $strictCallables = true;
    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $buffer = '';

        $buffer .= $indent . '<footer>
';
        $buffer .= $indent . '    <p>Creato da <em>';
        $value = $this->resolveValue($context->find('autore_footer'), $context);
        $buffer .= ($value === null ? '' : htmlspecialchars($value, 3, 'UTF-8'));
        $buffer .= '</em></p>
';
        $buffer .= $indent . '</footer>';

        return $buffer;
    }
}
