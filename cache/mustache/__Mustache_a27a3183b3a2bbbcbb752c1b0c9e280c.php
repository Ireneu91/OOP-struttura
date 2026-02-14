<?php

class __Mustache_a27a3183b3a2bbbcbb752c1b0c9e280c extends \Mustache\Template
{
    protected $strictCallables = true;
    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $buffer = '';

        $buffer .= $indent . '<div class="container my-5">
';
        $buffer .= $indent . '    <h3 class="my-4">Registrazione utente</h3>
';
        $buffer .= $indent . '    <form method="POST">   <!-- richiesta al server-->
';
        $buffer .= $indent . '        <div class="mb-3">
';
        $buffer .= $indent . '        <label for="exampleFormControlInput1" class="form-label">Username</label>
';
        $buffer .= $indent . '        <input required name="username" type="text" class="form-control" id="exampleFormControlInput1" placeholder="username">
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
        $buffer .= $indent . '        <label for="exampleFormControlInput3" class="form-label">Email</label>
';
        $buffer .= $indent . '        <input required name="email" type="email" class="form-control" id="exampleFormControlInput3" placeholder="name@example.com">
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '        <div class="mb-3">
';
        $buffer .= $indent . '        <label for="exampleFormControlInput4" class="form-label">Nome</label>
';
        $buffer .= $indent . '        <input required name="nome" type="text" class="form-control" id="exampleFormControlInput4" placeholder="nome">
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '        <div class="mb-3">
';
        $buffer .= $indent . '        <label for="exampleFormControlInput5" class="form-label">Cognome</label>
';
        $buffer .= $indent . '        <input required name="cognome" type="text" class="form-control" id="exampleFormControlInput5" placeholder="cognome">
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '        <div class="mb-3">
';
        $buffer .= $indent . '        <label for="exampleFormControlInput6" class="form-label">Data nascita</label>
';
        $buffer .= $indent . '        <input required name="data_nascita" type="date" class="form-control" id="exampleFormControlInput6" placeholder="data di nascita">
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
