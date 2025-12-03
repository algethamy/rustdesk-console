# RustDesk FreeConsole

A modern, colorful web-based console for managing RustDesk peer connections. This Laravel application provides real-time monitoring and management of your RustDesk connections with a beautiful, modern UI.

## Features

- **Real-time Monitoring**: Auto-refreshes every 500ms to show live connection status
- **Color-coded Status**: Visual indicators for Active (green), Blocked (red), and Undefined (gray) connections
- **One-click Connections**: Direct `rustdesk://` protocol links for instant connections
- **Peer Management**: Edit notes and status for individual peers
- **Bulk Operations**: Apply notes to multiple peers at once
- **Expandable Details**: View all peer information with expandable rows
- **Modern UI**: Beautiful gradient design with smooth animations

## Requirements

- PHP 8.1 or higher
- Laravel 10.x
- SQLite3 (for the external RustDesk database)
- Composer
- Node.js and NPM (for asset compilation)

## Installation

1. Clone or copy the project files to your Laravel application
2. Make sure your RustDesk database file (`db_v2.sqlite3`) is located in the project root
3. Run the following commands:

```bash
composer install
npm install
npm run build
```

4. Make sure your web server can read the `db_v2.sqlite3` file

## Database Configuration

The application connects to RustDesk's SQLite database to read peer information. The external database connection is configured in `config/database.php` as `sqlite_external`.

## Usage

1. Access the console at `/rustdesk-console` in your Laravel application
2. The page will automatically display all peers from the RustDesk database
3. Use the "Connect" buttons to initiate remote connections
4. Expand rows to see additional peer information
5. Use the control panel for quick actions:
   - Show Private Key
   - Edit Note (individual or bulk)
   - Edit Record

## Key Components

- `app/Livewire/RustDeskConsole.php`: Main Livewire component
- `app/Models/Peer.php`: Model for interacting with peer data
- `resources/views/livewire/rust-desk-console.blade.php`: Component view
- `resources/views/rustdesk-console.blade.php`: Main page layout

## Functionality

- **Auto-refresh**: Data updates every 500ms
- **Status Management**: Color-coded visual status indicators
- **Note Editing**: Individual and bulk note editing capabilities
- **Connection Links**: Direct protocol links for instant connections
- **Modal Dialogs**: For all editing operations with smooth animations
- **Responsive Design**: Works on all device sizes

## Security

- The application reads only from the external database
- No modifications are made to the RustDesk database without explicit user action
- All database queries use Laravel's Eloquent ORM for protection

## Customization

You can customize the appearance by modifying the CSS classes and gradients in the main view file. The color scheme uses Tailwind CSS utility classes with custom gradients for unique styling.

## License

[Specify your license here]