{
  description = "inf653 midterm project";

  inputs = {
    nixpkgs.url = "github:nixos/nixpkgs?ref=nixos-unstable";
  };

  outputs = {
    self,
    nixpkgs,
  }: let
    system = "x86_64-linux";
    pkgs = nixpkgs.legacyPackages.${system};
  in {
    devShells."${system}".default = pkgs.mkShellNoCC {
      buildInputs = with pkgs; [
        (php.withExtensions ({
          enabled,
          all,
        }:
          enabled ++ (with all; [pdo pdo_mysql])))
        mariadb
      ];
      shellHook = ''
        export DB_HOST="127.0.0.1"
        export DB_PORT="3306"
        export DB_NAME="quotesdb"
        export DB_USER="root"
        export DB_PASS=""

        export DB_DIR="$PWD/.data"
        export DB_SOCK="$DB_DIR/mariadb.sock"

        if [ ! -d "$DB_DIR" ]; then
          mariadb-install-db --datadir=$DB_DIR
        fi
      '';
    };
  };
}
