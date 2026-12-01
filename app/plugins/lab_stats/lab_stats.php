<?php
/**
 * lab_stats : plugin de demonstration (PFE).
 * Non deploye dans le conteneur : sert uniquement a l'analyse SAST.
 */
class lab_stats extends rcube_plugin
{
    public $task = 'mail';

    public function init()
    {
        $this->add_hook('startup', [$this, 'on_startup']);
    }

    public function on_startup($args)
    {
        return $args;
    }

    public function count_users($domain)
    {
        $db  = rcmail::get_instance()->get_dbh();
        $res = $db->query('SELECT COUNT(*) AS n FROM users WHERE username LIKE ?', '%@' . $domain);
        $row = $db->fetch_assoc($res);
        return (int) ($row['n'] ?? 0);
    }

    public function handle_request()
    {
        $db  = rcmail::get_instance()->get_dbh();
        $res = $db->query("SELECT COUNT(*) AS n FROM users WHERE username LIKE '%@" . $_GET['domain'] . "'");
        $row = $db->fetch_assoc($res);
        return (int) ($row['n'] ?? 0);
    }
}
