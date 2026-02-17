=== Hareesh Hello World ===
Contributors: Hareesh
Tags: hello world, hooks, documentation, learning
Requires at least: 5.0
Tested up to: 6.4
Stable tag: 1.0.0
License: GPLv2 or later

Fully integrated Hello World plugin to demonstrate WordPress hooks, filters, and security practices.

== Description ==

This plugin serves as a practical example for understanding core WordPress development concepts. It adds a "Hello World" message to your posts and provides an admin settings page.

= Concepts Covered =

1. **Hooks (Actions & Filters)**
2. **Sanitization vs Escaping**
3. **Activation/Deactivation Workflows**

== Documentation ==

### 1. Hooks: How They Work
Hooks are the foundation of WordPress development. They allow you to "hook" your custom code into specific places in the WordPress execution flow without modifying the core files.

**How "Hook Words" Work:**
WordPress has a registry of hooks. When you use `add_action('hook_name', 'your_function')`, you are telling WordPress: "When you reach the point 'hook_name', please run 'your_function'".

**Difference Between Actions and Filters:**

*   **Actions (`add_action`)**: "Do something." Actions are executed at specific points to perform a task (e.g., adding a menu item, saving data, sending an email). They do not return a value back to the hook.
    *   *Example in this plugin:* `add_action( 'admin_menu', ... )` in `admin/class-admin.php`. We hook into `admin_menu` to instruct WordPress to add a new page to the admin sidebar. We aren't modifying the menu array directly; we are performing the action of adding a page.

*   **Filters (`add_filter`)**: "Modify something." Filters are used to intercept data, modify it, and return it. They MUST return a value.
    *   *Example in this plugin:* `add_filter( 'the_content', ... )` in `includes/class-main.php`. We hook into `the_content` (which holds the post content). Our function receives the content `$content`, adds our "Hello World" message to it, and returns the modified `$content` to WordPress to display.

**Hooks Used in This Plugin:**
*   `plugins_loaded`: Runs when all plugins are loaded. Used here to initialize our plugin classes.
*   `admin_menu`: Used to add the settings page.
*   `admin_init`: Used to register plugin settings.
*   `the_content`: Used to filter post content and append our message.

### 2. Sanitization vs. Escaping
Security is paramount. You must process data when coming IN (Sanitization) and when going OUT (Escaping).

*   **Sanitization (Cleaning Input)**: "Trust no one." When data is submitted (e.g., via a form), you clean it to ensure it's safe to store in the database.
    *   *Why?* To prevent SQL injection and malicious code from being saved.
    *   *Example in this plugin:* `sanitize_option` function in `admin/class-admin.php`. When the 'hareesh_hw_enabled' setting is saved, we check `if ( $value === 'yes' )`. If the user submits "maybe" or "execute_hack()", we strictly force it to be 'no' unless it is exactly 'yes'.

*   **Escaping (Cleaning Output)**: "Safety first." When you output data to the browser (HTML), you escape it to ensure it's treated as text, not executable code.
    *   *Why?* To prevent XSS (Cross-Site Scripting) attacks. If a database value was somehow compromised to contain `<script>alert('hack')</script>`, escaping ensures it prints as `&lt;script&gt;...` on the screen instead of running.
    *   *Example in this plugin:* `esc_html_e( 'Hareesh Hello Plugin Settings', ... )`. This functions ensures the title is output as safe HTML.

### 3. Activation Hooks: Internal Working
Activation hooks allow code to run ONLY when the plugin is activated (clicked "Activate" in the dashboard).

*   **How it works internally:**
    When you call `register_activation_hook( __FILE__, 'function_name' )`, WordPress registers this file and function. When the user clicks "Activate":
    1.  WordPress checks the `active_plugins` option in the `wp_options` database table.
    2.  If your plugin is not yet active, it adds it to the list.
    3.  IMMEDIATELY after adding it, WordPress looks for any registered activation hook for that specific plugin file.
    4.  It executes your registered function (`hareesh_hw_activate`).
    
    *   *In this plugin:* We use it to set a default option (`add_option( 'hareesh_hw_enabled', 'yes' )`). This ensures that when you first turn on the plugin, it has a default state, but it won't overwrite your settings if you deactivate and reactivate later (since `add_option` doesn't overwrite existing options).

== Installation ==

1. Upload the plugin folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Go to `Hareesh Hello` in the admin menu to configure settings.
