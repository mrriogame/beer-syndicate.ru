<?php
namespace App;

class Config
{
    const DB_HOST = 'localhost';
    const DB_NAME = 'your_database_name';
    const DB_USER = 'your_database_user';
    const DB_PASS = 'your_database_password';
    
    public static function baseUrl(): string
    {
        return '/';
    }
    
    // Адрес отправителя писем
    public const MAIL_FROM = 'no-reply@your-domain.ru';
    public const MAIL_FROM_NAME = 'Пивной Синдикат';
}
