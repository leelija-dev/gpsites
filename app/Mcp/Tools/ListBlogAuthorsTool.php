<?php

namespace App\Mcp\Tools;

use App\Mcp\Support\BlogWriter;
use App\Models\Admin;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[IsReadOnly]
#[Description('List the admin accounts that can be a blog post author, which one is the default, and whether each has the bio and photo shown in the author box.')]
class ListBlogAuthorsTool extends Tool
{
    protected string $name = 'list_blog_authors';

    public function handle(Request $request): Response
    {
        try {
            $default = BlogWriter::defaultAuthor()->id;
        } catch (ValidationException) {
            $default = null;
        }

        return Response::json([
            'default_author_found' => $default !== null,
            'authors' => Admin::query()->orderBy('name')->get()->map(fn ($a) => [
                'id' => $a->id,
                'name' => $a->name,
                'is_default' => $a->id === $default,
                'bio' => $a->description,
                'has_photo' => (bool) $a->image,
            ])->values(),
        ]);
    }
}
