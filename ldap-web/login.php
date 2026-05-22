<?php

$ldap_host = "ldap://localhost";
$ldap_dn = "dc=webJoana,dc=cat";

$username = $_POST['username'];
$password = $_POST['password'];

// Connexió LDAP
$ldapconn = ldap_connect($ldap_host);

ldap_set_option($ldapconn, LDAP_OPT_PROTOCOL_VERSION, 3);

if ($ldapconn) {

    // Intent d'autenticació directa amb DN
    $user_dn = "uid=$username,ou=usuaris,$ldap_dn";

    $bind = @ldap_bind($ldapconn, $user_dn, $password);

    if ($bind) {
        header("Location: success.html");
        exit;
    } else {
        header("Location: error.html");
        exit;
    }

} else {
    echo "Error de connexió LDAP";
}
?>
