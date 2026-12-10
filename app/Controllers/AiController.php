<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Services\AiService;

final class AiController extends Controller
{
    public function index(): void
    {
        $user = $this->requireUser();
        $conversations = AiService::history((int) $user['id'], 20);
        $active = !empty($conversations) ? (int) $conversations[0]['id'] : null;
        $messages = $active !== null ? AiService::messages($active, (int) $user['id']) : [];

        $this->view('ai/index', [
            'conversations' => $conversations,
            'active_conversation_id' => $active,
            'messages' => $messages,
        ]);
    }

    public function history(): void
    {
        $user = $this->requireUser();
        $this->view('ai/history', ['conversations' => AiService::history((int) $user['id'], 100)]);
    }
}
