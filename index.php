<?php
$listings = [
    [
        'id' => 3,
        'title' => 'Data Analyst',
        'description' => 'Analyze and interpret complex data sets',
        'salary' => 45000,
        'location' => 'Makati City, Philippines',
        'tags' => ['SQL', 'Python', 'Excel']
    ],
    [
        'id' => 1,
        'title' => 'Web Developer',
        'description' => 'Build and maintain modern websites',
        'salary' => 40000,
        'location' => 'Remote',
        'tags' => []
    ],
    [
        'id' => 5,
        'title' => 'Backend Developer',
        'description' => 'Develop and maintain server-side logic',
        'salary' => 48000,
        'location' => 'Taguig City, Philippines',
        'tags' => ['PHP', 'Node.js', 'MySQL']
    ],
    [
        'id' => 2,
        'title' => 'UI/UX Designer',
        'description' => 'Design clean and user-friendly interfaces',
        'salary' => 35000,
        'location' => 'Iloilo City, Philippines',
        'tags' => ['Figma', 'UX', 'UI']
    ],
    [
        'id' => 4,
        'title' => 'DevOps Engineer',
        'description' => 'Manage and optimize deployment pipelines',
        'salary' => 50000,
        'location' => 'Clark, Pampanga, Philippines',
        'tags' => ['Docker', 'CI/CD', 'AWS']
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Job Listings</title>
</head>

<body class="bg-gray-100">

<!-- HEADER -->
<header class="bg-gray-900 text-white p-5 shadow">
    <h1 class="text-xl font-semibold">Job Listings</h1>
</header>

<!-- CONTAINER -->
<div class="max-w-4xl mx-auto p-6 space-y-5">

    <?php foreach ($listings as $index): ?>

        <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition border border-gray-200 p-5">

            <!-- TITLE -->
            <h2 class="text-lg font-semibold text-gray-800">
                <?= $index['title'] ?>
            </h2>

            <!-- DESCRIPTION -->
            <p class="text-gray-500 text-sm mt-1">
                <?= $index['description'] ?>
            </p>

            <div class="mt-4 text-sm space-y-2 text-gray-700">

                <!-- SALARY -->
                <div>
                    <strong class="text-gray-800">Salary:</strong>
                    <?= '₱' . number_format($index['salary']) ?>

                    <?=
                        $index['salary'] >= 50000
                            ? '<span class="ml-2 px-2 py-1 text-xs rounded bg-gray-200 text-gray-700">Senior</span>'
                            : ($index['salary'] >= 45000
                                ? '<span class="ml-2 px-2 py-1 text-xs rounded bg-gray-200 text-gray-600">Mid</span>'
                                : '<span class="ml-2 px-2 py-1 text-xs rounded bg-gray-100 text-gray-500">Junior</span>'
                            )
                    ?>
                </div>

                <!-- LOCATION -->
                <div>
                    <strong class="text-gray-800">Location:</strong>
                    <?= $index['location'] ?>

                    <?=
                        $index['location'] === 'Remote'
                            ? '<span class="ml-2 px-2 py-1 text-xs rounded bg-gray-200 text-gray-700">Remote</span>'
                            : '<span class="ml-2 px-2 py-1 text-xs rounded bg-gray-100 text-gray-600">On-site</span>'
                    ?>
                </div>

                <!-- TAGS -->
                <div>
                    <?=
                        !empty($index['tags'])
                            ? '<strong class="text-gray-800">Tags:</strong> ' .
                                implode(', ', array_map(fn($t) => "<span class='text-gray-600'>$t</span>", $index['tags']))
                            : '<span class="text-gray-400 italic">No tags</span>'
                    ?>
                </div>

            </div>
        </div>

    <?php endforeach; ?>

</div>

</body>
</html>