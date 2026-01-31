\# PHP Online Experiment Template (PHP + SQLite)



A minimal \*\*online experiment\*\* starter template to demonstrate hands-on implementation:

\- consent → task → submit → thank-you flow

\- \*\*random assignment\*\* to experimental conditions (A/B)

\- response-time (RT) logging + basic metadata

\- persistent storage in \*\*SQLite\*\*

\- \*\*CSV export\*\* endpoint for analysis



> This repo is intentionally minimal and meant as a portfolio proof-of-work for experimental project operations.



---



\## Features



\- ✅ Consent page

\- ✅ Random assignment to conditions `A` / `B`

\- ✅ Belief elicitation input (0–100)

\- ✅ Logs: condition, timestamps, RT (ms), user-agent, optional Prolific PID

\- ✅ Data stored in SQLite (`/data/experiment.sqlite`)

\- ✅ CSV export via `/admin.php`



---



\## Tech stack



\- PHP 8+ (built-in server supported)

\- SQLite (via PDO)



---



\## Quickstart (local)



1\) Configure secrets (edit `config.php`):

\- `admin\_password`

\- `ip\_salt`



2\) Start the server from the `public/` folder:



```bash

cd public

php -S localhost:8000


## Screenshots

![Consent](docs/web_experiment001.png)
![Task](docs/web_experiment002.png)
![Submit](docs/web_experiment003.png)
![Export](docs/web_experiment004.png)


