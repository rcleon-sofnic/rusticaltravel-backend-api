# README #

Rustical Travel backend API (Laravel)

### What is this repository for? ###

* Api calls to manage backoffice operations
* Version 0.0.1
* PHP 8.1
* Laravel 9

### Starting and Stoping Sail ###

Configure a Bash alias that allows you to execute Sail's commands more easily:
alias sail='[ -f sail ] && bash sail || bash vendor/bin/sail'

* sail up -d
* sail stop

IMPORTANT!!! The db container has been removed from this project. You must lunch the Rustical Joomla docker to access to the shared db.

More info:
https://laravel.com/docs/9.x/sail

### Xdebug - Laravel Sail with PhpStorm

https://www.youtube.com/watch?v=Xgn0EtB4chc

### Create Models from DB ###

* sail artisan code:models --table=ohdi9_avz_contracts
* This create a model with name Ohdi9AvzContrat. 
* Rename to Contract and change ClassName too inside file.

### Create Form Requests ###

* sail artisan make:request ContractRequest
* This create a request form validation
* Remove "use Illuminate\Foundation\Http\FormRequest;"

### Create Model Resources ###

* sail artisan make:resource ContractResource
* This create a uniform format for the data returned for models.

### Create Controllers from Model ###

* sail artisan make:controller Api/V1/ContractController --resource --model=Contract
* This create the controller for the model
* --resource create a controller to handle then CRUD routes (Create, Read, Update, Delete).
* Change "Request" params to "ContractRequest"
* Delete "create" and "edit" functions. They are used in Laravel Front 
