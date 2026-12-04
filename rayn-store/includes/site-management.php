<?php
declare(strict_types=1);
require_once __DIR__.'/db.php';

function editableSections(): array
{
    return [
        'about' => ['О бренде', 'RAYN — российский бренд в стиле современного минимализма. Мы создаём базовые и акцентные вещи, которые остаются актуальными вне времени и трендов.'],
        'lookbook' => ['Lookbook', 'Базовые формы, расслабленный крой и внимание к деталям.'],
    ];
}

function sectionText(string $slug): string
{
    try {
        $db = database();
        if ($db) {
            $query = $db->prepare('SELECT body FROM site_content WHERE slug = ?');
            $query->execute([$slug]);
            $value = $query->fetchColumn();
            if ($value !== false) return (string)$value;
        }
    } catch (PDOException $error) {
        error_log('RAYN could not read site content');
    }
    return editableSections()[$slug][1];
}

function memberCanManage(): bool
{
    $memberId = $_SESSION['member_id'] ?? null;
    if (!$memberId) return false;
    try {
        $db = database();
        if (!$db) return false;
        $query = $db->prepare('SELECT member_id FROM site_admins WHERE member_id = ?');
        $query->execute([$memberId]);
        return $query->fetchColumn() !== false;
    } catch (PDOException $error) {
        error_log('RAYN could not read site permissions');
        return false;
    }
}

function trackStorefrontView(string $route): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'GET' || !in_array($route, ['home','catalog','product','about','lookbook','cart'], true)) return;
    $day = gmdate('Y-m-d');
    $newVisit = ($_SESSION['rayn_visit_day'] ?? null) !== $day ? 1 : 0;
    try {
        $db = database();
        if (!$db) return;
        $upsert = $db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite'
            ? 'ON CONFLICT(day) DO UPDATE SET visits = site_activity.visits + excluded.visits, views = site_activity.views + 1'
            : 'ON DUPLICATE KEY UPDATE visits = visits + VALUES(visits), views = views + 1';
        $statement = $db->prepare('INSERT INTO site_activity (day, visits, views) VALUES (?, ?, 1) '.$upsert);
        $statement->execute([$day, $newVisit]);
        $_SESSION['rayn_visit_day'] = $day;
    } catch (PDOException $error) {
        error_log('RAYN could not record aggregate storefront traffic');
    }
}
