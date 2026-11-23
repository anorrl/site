# .anorrl
also known as ANOtherRobloxRetakeLol

This project uses the second edition of ANSRAL. At least it's planned to anyways,

this is a FOSS project, you can submit issues and pull requests.

## .info

Check out the [Trello page](https://trello.com/b/7NXCTXXp/anorrl-2016) to see what's on the to-do list!

**You need a minimum of PHP 8.4 to be able to use this source! (Gotta be secure!)**

<img width="220" height="220" alt="wait i think thats daria" src="https://github.com/user-attachments/assets/353173da-b68b-4df4-a4b6-e253ac7c7ea7" />

Info about contributing moved to its own document.

### .what_is_everything?

In the root folder, you will find the index and router scripts. The index is the entrypoint for the site (it also contains all the anorrl utility functions), meaning all url endpoints must be rewritten to it for the router. The router handles the endpoints, in there you can set an endpoint and its request type.

#### .router

usage:
```php
route(<request>, <endpoint>, <script>);
```

e.g.
```php
route("GET|POST", "/my/home", "/private/views/my/home.php");
```

You can also have it point to a non-php script, e.g images, js, json, txt etc. When loading non-php/non-images, the router will attempt to process the contents to replace certain things if defined. e.g `{domain}`= whatever you have defined the baseurl as in config.

#### .layout

we have the root (which we just went over), now `public`, `private` and `vendor`. the public folder is where frontend media such as sounds, images, js etc goes to for pages. Nothing special.

[todo: finish]


## .usage

Please be aware that when using this project, that it would be recommended that you credit us when you use the source for anything (or as a rehost).

And do NOT impersonate as us, we do not like that!!!

<hr>

thank you :]

![grace-dance](https://github.com/user-attachments/assets/ad358059-1c75-41bf-a094-da4eab365744)

