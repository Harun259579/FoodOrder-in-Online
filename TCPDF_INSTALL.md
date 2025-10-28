# TCPDF Installation for Invoice Generation

To enable PDF generation for invoices, you need to install the TCPDF library:

1. Create a vendor directory in the project root:

```bash
mkdir vendor
cd vendor
```

2. Install TCPDF via Composer:

```bash
composer require tecnickcom/tcpdf
```

Or download manually:

1. Download TCPDF from https://github.com/tecnickcom/TCPDF/releases
2. Extract the files to `vendor/tcpdf/`
3. The file structure should look like:

```
vendor/
  tcpdf/
    tcpdf.php
    config/
    fonts/
    ...
```
