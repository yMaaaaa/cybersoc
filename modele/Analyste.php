<?php
Class Analyste {
        private int $id;
        private string $nom;
        private string $prenom;
        private string $login;
        private string $password;
        private string $role;

        public function __construct(int $id, string $nom, string $prenom, string $login, string $password, string $role){
            $this->id = $id;
            $this->nom = $nom;
            $this->prenom = $prenom;
            $this->login = $login;
            $this->password = $password;
            $this->role = $role;
        }

        public function getId(){
            return $this->id;
        }

        public function getNom(){
            return $this->nom;
        }

        public function getPrenom(){
            return $this->prenom;
        }

        public function getLogin(){
            return $this->login;
        }

        public function getPassword(){
            return $this->password;
        }

        public function getRole(){
            return $this->role;
        }

        /** Vrai si le compte est admin */
        public function estAdmin(): bool {
            return $this->role === 'admin';
        }
}