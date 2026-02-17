<!DOCTYPE html>
<html>
<head>
    <title>{{ h $title }}</title>
</head>
<body>
    <!-- Plain tag (non-echo) -->
    {{ if ($showHeader): }}
    <h1>{{h $heading }}</h1>
    {{ endif }}

    <!-- Escaped echo tags -->
    <p>HTML escaped: {{h $userInput }}</p>
    <a href="{{a $url }}">{{h $linkText }}</a>
    <p>URL encoded: {{u $query }}</p>
    <p>CSS escaped: {{c $style }}</p>
    <script>var data = {{j $jsonData }};</script>

    <!-- Raw echo tag -->
    <div>{{= $rawHtml }}</div>

    <!-- Tilde whitespace control -->
    {{~ foreach ($items as $item): ~}}
        <li>{{h $item }}</li>
    {{~ endforeach ~}}

    <!-- Multi-line tag -->
    {{
        $count = count($items);
        echo $count;
    }}

    <!-- Escaped braces (literal output) -->
    <p>Use {\{ and }\} to output literal braces.</p>

    <!-- Standard PHP tags work too -->
    <?php $computed = strtoupper($title); ?>
    <p><?= htmlspecialchars($computed) ?></p>

    <!-- Mixed HTML and Qiq -->
    <ul class="list">
        {{ foreach ($users as $user): }}
        <li data-id="{{a $user->id }}">
            {{h $user->name }} - {{h $user->email }}
        </li>
        {{ endforeach }}
    </ul>
</body>
</html>
