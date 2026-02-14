<?php

class __Mustache_19cec23c104562b2402d678428a35934 extends \Mustache\Template
{
    protected $strictCallables = true;
    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $buffer = '';

        $buffer .= $indent . '<div class="container my-5">
';
        $buffer .= $indent . '    <h3 class="my-4">Accesso utente</h3>
';
        $buffer .= $indent . '    <form method="POST" action="login">   <!-- richiesta al server, poi index, poi router e poi su post_contatti -->
';
        $buffer .= $indent . '        <div class="mb-3">
';
        $buffer .= $indent . '        <label for="exampleFormControlInput1" class="form-label">Email utente</label>
';
        $buffer .= $indent . '        <input required name="username" type="text" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '        <div class="mb-3">
';
        $buffer .= $indent . '        <label for="exampleFormControlinput2" class="form-label">Password</label>
';
        $buffer .= $indent . '        <input required name="password" type="password" class="form-control" id="exampleFormControlControlinput2" placeholder="password"></input>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '        <div class="mb-3">
';
        $buffer .= $indent . '            <button type="submit" class="btn btn-success">Sign in</button>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </form>
';
        $buffer .= $indent . '</div>';

        return $buffer;
    }
}
