# Customer Relationship Management (CRM) System

A web-based CRM system built with PHP and MySQL that helps sales teams track customers through the entire sales cycle. This system allows salespeople to manage leads, opportunities, tasks, and customer relationships efficiently.

## Features

### For Salespeople:
- Access and manage tasks
- View and track leads
- Create new tasks for each lead
- Manage opportunities
- Track closed sales (Customers/Won)

### For Sales Managers:
- Manage all customers
- Manage sales team
- View current sales activities
- Access sales pipeline reports

## System Architecture

### Building Blocks

- **Leads**: Initial contacts and prospects
- **Accounts**: Information about companies you do business with
- **Contact**: Information about people you know and work with
- **Opportunities**: Qualified leads ready for conversion
- **Activities**: Tasks, meetings, phone calls, emails, and other customer interactions
- **Sales**: Sales team management
- **Dashboard**: Key information at a glance with drill-down capabilities

## Technology Stack

- **PHP 8.4** with Apache
- **MySQL 8.0**
- **phpGrid Lite** - Datagrid library for CRUD operations
- **Docker** - Containerized deployment
- **Composer** - Dependency management

## Prerequisites

- Docker and Docker Compose installed on your system
- Git (to clone the repository)

## Quick Start with Docker

The project is configured to run using Docker Compose, which sets up both the web server and database automatically.

### 1. Clone the Repository

```bash
git clone <repository-url>
cd CRM-System-WebApp
```

### 2. Start the Application

```bash
docker-compose up -d
```

This command will:
- Build the PHP 8.4 Apache container
- Start MySQL 8.0 database container
- Automatically import the database schema from `database/install.sql`
- Make the application available at `http://localhost:8080`

### 3. Access the Application

Open your browser and navigate to:
```
http://localhost:8080
```

The application will redirect to the Tasks page by default.

### 4. Stop the Application

```bash
docker-compose down
```

To also remove volumes (this will delete the database data):
```bash
docker-compose down -v
```

## Docker Configuration

### Services

The `docker-compose.yml` file defines two services:

1. **web** - PHP 8.4 with Apache
   - Port: `8080:80`
   - Container name: `crm_web`
   - Automatically installs Composer dependencies
   - Mounts project files for live development

2. **db** - MySQL 8.0
   - Port: `3306:3306`
   - Container name: `crm_db`
   - Database: `custom_crm`
   - User: `crm_user`
   - Password: `crm_password`
   - Root password: `rootpassword`

### Environment Variables

The web container uses:
- `APACHE_DOCUMENT_ROOT=/var/www/html`
- `DOCKER_ENV=true` (enables Docker-specific configuration)

### Volumes

- Project files are mounted for live code changes
- Database data is persisted in a Docker volume
- Vendor directories are mounted separately

## Database Structure

### Main Tables

- **contact** - Contains basic customer data (names, company addresses, project information)
- **notes** - Stores all sales activity information (meetings, phone calls, tasks)
- **users** - Holds login information and user roles (Sales Rep or Manager)

### Lookup Tables

- **contact_status** - Contact statuses (Lead, Opportunity, Customer/Won)
- **task_status** - Task statuses (Pending, Completed)
- **user_status** - User statuses (Active, Inactive)
- **todo_type** - Task types (Task, Meeting)
- **todo_desc** - Task descriptions (Follow Up Email, Phone Call, Conference, etc.)
- **roles** - User roles (Sales Rep, Manager)

### Database Schema

A database schema diagram is available in the `database` folder. The diagram shows all tables, relationships, primary keys, and foreign keys.

## CRM Main Pages

The application consists of four main pages, each representing a different stage in the sales cycle:

1. **Tasks** (`/sales/tasks.php`)
   - Displays all tasks and activities
   - Allows creating, editing, and managing tasks
   - Uses the Notes table for data storage

2. **Leads** (`/sales/leads.php`)
   - Shows initial contacts (Status = 1)
   - Filtered by sales representative
   - Each lead can have multiple associated notes

3. **Opportunities** (`/sales/opportunity.php`)
   - Displays qualified leads (Status = 2)
   - Similar structure to Leads page
   - Represents leads that have been qualified

4. **Customers / Won** (`/sales/customerwon.php`)
   - Shows closed sales (Status = 3)
   - Tracks successful conversions
   - Can have associated notes for follow-up activities

## phpGrid Configuration

The project uses phpGrid Lite for datagrid functionality. The configuration is automatically handled in Docker environments through `phpGrid_Lite/conf.php`.

### Database Connection Settings

The configuration file automatically detects the environment:
- **Docker**: Uses `db` as hostname with credentials from docker-compose.yml
- **Local**: Uses `localhost` with default MySQL settings

Key settings:
- `PHPGRID_DB_HOSTNAME` - Database host
- `PHPGRID_DB_USERNAME` - Database username
- `PHPGRID_DB_PASSWORD` - Database password
- `PHPGRID_DB_NAME` - Database name (`custom_crm`)
- `PHPGRID_DB_TYPE` - Database type (`mysqli`)
- `PHPGRID_DB_CHARSET` - Character set (`utf8mb4`)

## Development

### Project Structure

```
CRM-System-WebApp/
├── sales/              # Main application pages
│   ├── tasks.php       # Tasks management
│   ├── leads.php       # Leads management
│   ├── opportunity.php # Opportunities management
│   └── customerwon.php # Customers/Won management
├── inc/                # Include files
│   ├── head.php        # HTML head section
│   ├── menu.php        # Navigation menu
│   ├── footer.php      # Footer section
│   └── template.php    # Template file
├── css/                # Stylesheets
├── database/           # Database files
│   ├── install.sql     # Database schema and initial data
│   └── *.png           # Database diagram
├── phpGrid_Lite/       # phpGrid library (do not modify)
├── Dockerfile          # PHP container configuration
└── docker-compose.yml  # Docker Compose configuration
```

### Code Changes

Since volumes are mounted, any changes to PHP files will be immediately reflected. Just refresh your browser to see updates.

### Database Access

To access the MySQL database directly:

```bash
docker exec -it crm_db mysql -u crm_user -pcrm_password custom_crm
```

Or using root:
```bash
docker exec -it crm_db mysql -u root -prootpassword custom_crm
```

## Troubleshooting

### Port Already in Use

If port 8080 is already in use, modify the port mapping in `docker-compose.yml`:
```yaml
ports:
  - "8081:80"  # Change 8080 to your preferred port
```

### Database Connection Issues

1. Ensure the database container is running:
   ```bash
   docker-compose ps
   ```

2. Check database logs:
   ```bash
   docker-compose logs db
   ```

3. Verify database credentials in `phpGrid_Lite/conf.php`

### Permission Issues

If you encounter permission issues, rebuild the containers:
```bash
docker-compose down
docker-compose up -d --build
```

## License

[Add your license information here]

## Contributing

[Add contribution guidelines here]
