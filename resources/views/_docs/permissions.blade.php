{{-- 
========================================================
📌 PERMISSION CHEAT SHEET (Spatie + Laravel 11)
========================================================

FORMAT:
module.action

EXAMPLES:
users.view
users.create
users.edit
users.delete

roles.view
roles.assign
roles.revoke

========================================================
--}}

<h2>🔐 Permission Cheat Sheet</h2>

<h3>👤 Users Module</h3>
<ul>
    <li>users.view → view users list</li>
    <li>users.create → create user</li>
    <li>users.edit → edit user</li>
    <li>users.delete → delete user</li>
</ul>

<h3>🎭 Roles Module</h3>
<ul>
    <li>roles.view → view roles</li>
    <li>roles.assign → assign permissions/roles</li>
    <li>roles.revoke → revoke permissions/roles</li>
</ul>

<hr>

<h3>🧠 Blade Usage</h3>

<pre>
@can('users.create')
    <a href="#">Create User</a>
@endcan
</pre>

<pre>
@canany(['users.edit', 'users.delete'])
    <button>Admin Actions</button>
@endcanany
</pre>

<hr>

<h3>🧠 Controller Usage</h3>

<pre>
$this->middleware('permission:users.view')->only('index');
$this->middleware('permission:users.create')->only(['create', 'store']);
$this->middleware('permission:users.edit')->only(['edit', 'update']);
$this->middleware('permission:users.delete')->only('destroy');
</pre>