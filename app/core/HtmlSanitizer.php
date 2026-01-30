<?php
namespace App\Core;

/**
 * Простой HTML-санитайзер.
 * Разрешает только безопасные теги и атрибуты.
 */
class HtmlSanitizer
{
    /**
     * Разрешённые теги и их атрибуты
     */
    private static array $allowedTags = [
        'b'      => [],
        'strong' => [],
        'i'      => [],
        'em'     => [],
        'u'      => [],
        's'      => [],
        'strike' => [],
        'a'      => ['href', 'title', 'target'],
        'br'     => [],
        'p'      => [],
        'span'   => [],
    ];

    /**
     * Разрешённые протоколы для ссылок
     */
    private static array $allowedProtocols = [
        'http',
        'https',
        'mailto',
    ];

    /**
     * Очищает HTML, оставляя только безопасные теги и атрибуты.
     */
    public static function sanitize(?string $html): string
    {
        if ($html === null || $html === '') {
            return '';
        }

        // Убираем null-байты и прочий мусор
        $html = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $html);

        // Парсим HTML
        $dom = new \DOMDocument('1.0', 'UTF-8');
        
        // Подавляем ошибки парсинга (HTML может быть невалидным)
        libxml_use_internal_errors(true);
        
        // Оборачиваем в div, чтобы сохранить структуру
        $wrapped = '<div>' . $html . '</div>';
        $dom->loadHTML(
            '<?xml encoding="UTF-8">' . $wrapped,
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        
        libxml_clear_errors();

        // Рекурсивно обрабатываем все узлы
        self::sanitizeNode($dom->documentElement);

        // Извлекаем содержимое div-обёртки
        $output = '';
        $wrapper = $dom->getElementsByTagName('div')->item(0);
        
        if ($wrapper) {
            foreach ($wrapper->childNodes as $child) {
                $output .= $dom->saveHTML($child);
            }
        }

        return trim($output);
    }

    /**
     * Рекурсивно обрабатывает узел DOM
     */
    private static function sanitizeNode(\DOMNode $node): void
    {
        // Собираем дочерние узлы в массив (т.к. будем модифицировать)
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child instanceof \DOMElement) {
                $tagName = strtolower($child->tagName);

                // Проверяем, разрешён ли тег
                if (!isset(self::$allowedTags[$tagName])) {
                    // Тег не разрешён — заменяем его содержимым (удаляем тег, оставляем текст внутри)
                    self::unwrapNode($child);
                    continue;
                }

                // Тег разрешён — проверяем атрибуты
                $allowedAttrs = self::$allowedTags[$tagName];
                
                // Собираем атрибуты для удаления
                $attrsToRemove = [];
                foreach ($child->attributes as $attr) {
                    $attrName = strtolower($attr->name);
                    
                    // Удаляем все on* атрибуты (onclick, onload, etc.)
                    if (strpos($attrName, 'on') === 0) {
                        $attrsToRemove[] = $attr->name;
                        continue;
                    }
                    
                    // Удаляем style (можно использовать для атак)
                    if ($attrName === 'style') {
                        $attrsToRemove[] = $attr->name;
                        continue;
                    }

                    // Если атрибут не в белом списке — удаляем
                    if (!in_array($attrName, $allowedAttrs, true)) {
                        $attrsToRemove[] = $attr->name;
                        continue;
                    }

                    // Для href проверяем протокол
                    if ($attrName === 'href') {
                        $href = trim($attr->value);
                        
                        // Проверяем на javascript: и data: схемы
                        $hrefLower = strtolower($href);
                        $hrefLower = preg_replace('/\s+/', '', $hrefLower); // убираем пробелы
                        
                        $isSafe = false;
                        
                        // Разрешаем относительные ссылки
                        if (strpos($href, '/') === 0 || strpos($href, '#') === 0) {
                            $isSafe = true;
                        } else {
                            // Проверяем протокол
                            foreach (self::$allowedProtocols as $protocol) {
                                if (strpos($hrefLower, $protocol . ':') === 0) {
                                    $isSafe = true;
                                    break;
                                }
                            }
                        }
                        
                        if (!$isSafe) {
                            $attrsToRemove[] = $attr->name;
                        }
                    }
                }

                // Удаляем запрещённые атрибуты
                foreach ($attrsToRemove as $attrName) {
                    $child->removeAttribute($attrName);
                }

                // Рекурсивно обрабатываем детей
                self::sanitizeNode($child);
                
            } elseif ($child instanceof \DOMComment) {
                // Удаляем комментарии (могут содержать условные комментарии IE)
                $node->removeChild($child);
            }
        }
    }

    /**
     * Заменяет узел его содержимым (убирает тег, оставляет детей)
     */
    private static function unwrapNode(\DOMNode $node): void
    {
        $parent = $node->parentNode;
        
        // Сначала рекурсивно очищаем детей
        self::sanitizeNode($node);
        
        // Перемещаем всех детей перед текущим узлом
        while ($node->firstChild) {
            $parent->insertBefore($node->firstChild, $node);
        }
        
        // Удаляем пустой узел
        $parent->removeChild($node);
    }

    /**
     * Экранирует текст для безопасного вывода (без сохранения HTML)
     */
    public static function escape(?string $text): string
    {
        if ($text === null) {
            return '';
        }
        return htmlspecialchars($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}
