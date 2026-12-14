<?php // Provided by Armindeck: https://github.com/armindeck/tiny

switch($slug){
  case '': case 'index': case 'home':
  case 'blog':
    $data["content_view"] = "posts";
    echo view("layout", $data);
    break;
  case 'search':
    $data["s"] = secureString($_GET['s'] ?? '');
    echo view("search", $data);
    break;
  case 'login': case 'register': case 'forgot-password':
    echo view("auth", $data);
    break;
  case 'admin':
    $data["sc"] = secureString($_GET['sc'] ?? 'dashboard');
    $data["type"] = secureString($_GET['type'] ?? '');
    $data["id"] = secureString($_GET['id'] ?? '');
    echo view("admin", $data);
    break;
  default:
    $entry_slug = trim($slug, "/");
    $entry = null;
    if (strpos($entry_slug, "blog/") === 0) {
      foreach ($posts as $candidate_post) {
        if (
          is_array($candidate_post)
          && ($candidate_post["type"] ?? "") === "post"
          && ($candidate_post["template"] ?? "") === "blog"
          && trim((string) ($candidate_post["slug"] ?? ""), "/") === $entry_slug
        ) {
          $entry = $candidate_post;
          break;
        }
      }
    }

    if ($entry !== null) {
      $data["post"] = $entry;
      $data["content_view"] = "entry";
      echo view("layout", $data);
      break;
    }

    $page = null;
    foreach ($posts as $candidate_page) {
      if (
        is_array($candidate_page)
        && ($candidate_page["type"] ?? "") === "page"
        && trim((string) ($candidate_page["slug"] ?? ""), "/") === $entry_slug
      ) {
        $page = $candidate_page;
        break;
      }
    }

    if ($page !== null) {
      $data["post"] = $page;
      $data["content_view"] = "page";
      echo view("layout", $data);
      break;
    }

    http_response_code(404);
    echo view("error", $data);
    break;
}