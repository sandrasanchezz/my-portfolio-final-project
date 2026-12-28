# Follow one project from the form to the homepage

## First try it without opening the code

Open the public page in tab A. Sign in and open Manage Projects in tab B.

1. Type **Web** in Category or tool and **Computes two numbers** in Description. Leave Title empty. Press Add project. Laravel sends back a title error. Nothing is saved.
2. Enter **My Calculator** as the title. Leave the link blank. Press Add project and refresh tab A. The new card appears first.
3. Press Edit on that card in tab B. Change its title to **My Any Any Calculator** and save. Refresh tab A. The original card changes because you updated the same ID.
4. Delete the practice card and confirm. Refresh tab A. Your other cards remain.

## How the parts work together

| File | What to look for |
| --- | --- |
| resources/js/pages/Projects.vue | FormKit draws the fields. v-model connects the typed title to projectForm.title. The submit event calls save(). |
| routes/web.php | Laravel matches the HTTP method and address. The auth check requires a login. The owner gate checks permission. |
| app/Providers/AppServiceProvider.php | The gate compares the signed-in user's ID with the one stored in portfolio_owners at row 1. |
| app/Http/Requests/ProjectRequest.php | Laravel checks the title, category, description and optional HTTP or HTTPS link and optional image filename before the controller saves anything. |
| app/Http/Controllers/ProjectController.php | store() creates a row, update() edits one and destroy() removes one. back() returns you to the editor. |
| app/Models/Project.php | The model connects PHP to the projects table. The fillable list names the five fields that can be saved together. |
| database/migrations/2026_01_01_000001_create_portfolio_tables.php | A migration describes the tables and columns. Each new project gets its own ID. |
| resources/js/pages/Welcome.vue and resources/js/components/portfolio/ProjectGallery.vue | Laravel reads saved rows. Inertia passes them to Welcome as projects. ProjectGallery repeats one card per project using v-for. |

Inertia lets Vue send data to Laravel and receive updated page data. SQLite keeps the records after you close the browser. A public tab that is already open still has the old list until it reloads.

| Action | Request | Controller method |
| --- | --- | --- |
| Show public page | GET / | portfolio |
| Load editor | GET /projects | index |
| Add | POST /projects | store |
| Edit project 4 | PUT /projects/4 | update |
| Delete project 4 | DELETE /projects/4 | destroy |

The number 4 is an example. Laravel uses the ID in the address to find the correct row. In save(), editing.value holds the selected ID. If it is empty, the form sends POST. If it holds an ID, the form sends PUT. clearForm() removes the selection after a successful save.

## Video part 1 · Implement Add Project

Practice first. Keep your completed copy safe. Use a second extracted folder with its own setup and demo owner for recording. In that copy, run the following from the folder containing artisan **before recording**. Git must be installed.

```sh
git apply docs/practice-add.patch
```

This removes the POST route, store method, title rule, title field and POST call in that practice copy. The rest of the app stays in place. If you used the Windows launcher, run `npm ci` in the practice folder to install the frontend tools. Keep the Laravel server running, then run `npm run dev` in another terminal. If you stopped the launcher, restart the server with `php artisan serve`. Sign in before recording so no password is visible. Write the missing code yourself on camera, explaining each step. Keep the complete version open as a reference.

1. In routes/web.php, inside the owner group below GET /projects, add the route. Explain why only the owner can submit it.

```php
Route::post('/projects', [ProjectController::class, 'store']);
```

2. In ProjectRequest.php, inside the rules array, add the title rule. Explain how the other rules check the description, category and optional link.

```php
'title' => 'required|string|max:100',
```

3. In ProjectController.php, above update(), write this method. Explain that validated() returns the checked fields and create() saves a new row.

```php
public function store(ProjectRequest $request)
{
    Project::create($request->validated());
    return back();
}
```

4. In Projects.vue, just inside the FormKit form above Category, add the title input. Explain how v-model keeps the value and errors shows Laravel's message.

```vue
<FormKit type="text" name="title" label="Title"
    v-model="projectForm.title" maxlength="100"
    :errors="projectForm.errors.title ? [projectForm.errors.title] : []" />
```

5. In the empty else block of save(), add the call below. Point out that the form's submit event runs save() and the success callback clears the fields.

```ts
projectForm.post("/projects", options);
```

6. Save your files. Show the missing-title error, add My Calculator, then refresh the public page. Explain that the record stays because SQLite saved it.

## Video part 2 · Walk through the system

1. Show your public profile, skills and project cards. Explain one project you made.
2. Show the sign-in page, sign in privately and use the sidebar to open Manage Projects.
3. Add, edit and delete a practice project. Refresh the public tab after each action.
4. Send a test message with a subject from the public form. Open Inbox, mark it as read and refresh. Explain that only the owner sees the inbox.

Record your own screen and voice. Keep this order. Submit your completed source. Keep the practice copy separate.
