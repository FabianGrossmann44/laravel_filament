{ pkgs, config, ... }:

{
  # PHP - devenv nutzt automatisch die neueste PHP-Version aus nixpkgs
  # https://devenv.sh/languages/#php
  languages.php = {
    enable = true;

    # Xdebug aktivieren (Step-Debugging + Profiling etc.)
    # https://devenv.sh/languages/#phplanguagesphpextensions
    extensions = [ "xdebug" ];

    # Xdebug-Konfiguration, gilt für CLI und FPM
    ini = ''
      [xdebug]
      xdebug.mode = debug
      xdebug.start_with_request = yes
      xdebug.client_host = 127.0.0.1
      xdebug.client_port = 9003
      xdebug.idekey = VSCODE
    '';

    # PHP-FPM Pool, den Caddy per FastCGI ansteuert
    fpm.pools.web.settings = {
      "pm" = "dynamic";
      "pm.max_children" = 5;
      "pm.start_servers" = 2;
      "pm.min_spare_servers" = 1;
      "pm.max_spare_servers" = 3;
    };
  };

  # MariaDB
  # https://devenv.sh/services/#mysql-mariadb
  services.mysql = {
    enable = true;
    package = pkgs.mariadb; # ist bereits der Standard, hier nur zur Klarheit gesetzt
    ensureUsers = [
            {
              name = "admin";
              password = "admin";
              ensurePermissions = {
                "*.*" = "ALL PRIVILEGES";
              };
            }
            {
              name = "test";
              password = "123";
              ensurePermissions = {
                "*.*" = "ALL PRIVILEGES";
              };
            }
          ];
  };

  # Caddy als Webserver, erreichbar über http://localhost:8080
  # https://devenv.sh/services/#caddy
  #root * ${config.devenv.root}<Datei Pfad angeben für die Index>
  services.caddy = {
    enable = true;
    config = ''
      http://localhost:8000 {
        root * ${config.devenv.root}/blog/public
        encode gzip
        php_fastcgi unix/${config.languages.php.fpm.pools.web.socket}
        file_server
      }
    '';
  };
  packages = [
    pkgs.dart-sass
    pkgs.lazygit
    pkgs.nodejs
  ];

  processes = {
    sass.exec = "sass --watch --style=expanded ${config.devenv.root}/blog/scss:${config.devenv.root}/blog/public/css";
  };
}
