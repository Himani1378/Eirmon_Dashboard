<?php
require ("fpdf/fpdf.php");
require "connection.php";

// Customer and invoice details
$info = [
  "customer" => "",
  "address" => ",",
  "invoice_no" => "",
  "invoice_date" => "",
  "due_date" => "",
  "total_amt" => "",
  "branch_bank_account_name" => "",
  "branch_bank_code" => "",
  "branch_bank_account_no" => "",
  "branch_complete_address" => "",
  "branch_email" => "",
  "branch_phone_number" => "",
];

$invoice_id = mysqli_real_escape_string($conn, $_GET["id"]);
$id_decode_url = urldecode($invoice_id);
$id_secure_decode = base64_decode($id_decode_url);

// Select Invoice Details From Database
$sql = "SELECT * FROM invoice_data_table 
        JOIN client_data_table ON invoice_data_table.invoice_client_id = client_data_table.client_id  JOIN  branch_bank_data ON  invoice_data_table.invoice_branch_id = branch_bank_data.branch_data_table_id JOIN branch_data_table ON invoice_data_table.invoice_branch_id = branch_data_table.branch_id
        WHERE invoice_id = {$id_secure_decode}";
$res = $conn->query($sql);
if ($res->num_rows > 0)
  {
  $row = $res->fetch_assoc();

  $info = [
    "customer" => $row["client_name"],
    "address" => $row["client_location"],
    "invoice_no" => $row["invoice_no"],
    "invoice_date" => date("d-m-Y", strtotime($row["date_issued"])),
    "due_date" => date("d-m-Y", strtotime($row["due_date"])),
    "total_amt" => $row["total_amt"],
    "sub_total" => $row["sub_total"],
    "discount_rate" => $row["discount_rate"],
    "tax_rate" => $row["tax_rate"],
    "branch_bank_account_name" => $row["branch_bank_account_name"],
    "branch_bank_code" => $row["branch_bank_code"],
    "branch_bank_account_no" => $row["branch_bank_account_no"],
    "branch_complete_address" => $row["branch_complete_address"],
    "branch_email" => $row["branch_email"],
    "branch_phone_number" => $row["branch_phone_number"],
  ];
  }

// Invoice Products
$products_info = [];

$invoice_id = mysqli_real_escape_string($conn, $_GET["id"]);
$id_decode_url = urldecode($invoice_id);
$id_secure_decode = base64_decode($id_decode_url);

// Select Invoice Product Details From Database
$sql = "SELECT * FROM invoice_product_data_table WHERE invoice_number = {$id_secure_decode}";
$res = $conn->query($sql);
if ($res->num_rows > 0)
  {
  while ($row = $res->fetch_assoc())
    {
    $products_info[] = [
      "name" => $row["item_names"],
      "cost" => $row["cost_per_item"],
      "qty" => $row["quantity"],
      "totalprice" => $row["price"],
    ];
    }
  }

class PDF extends FPDF
  {
  private $info;
  function Header()
{
    global $info;

    // Display Company Info
    $this->SetFont('Arial', 'B', 14);
    $this->SetTextColor(255, 0, 0);
    $this->Cell(60, 10, "EIRMON SOLUTIONS", 0, 1);

    // Add your logo image
    $imagePath = "images/logo.png"; // Change this to the actual path of your image
    $this->Image($imagePath, 20, 20, 30, 0, 'PNG'); // Adjusted X and Y positions
    
   

    // Empty cell to align subsequent cells to the right
    $this->Cell(120); // Adjusted width
    $this->SetFont('Arial', 'B', 12);
   

   // Set background color to blue
  //  $this->SetFillColor(0, 176, 241);
// Set text color to white
$this->SetTextColor(0,0,0); // R:255, G:255, B:255
$this->Cell(0, -10, '', 0, 10); // Adjust height as needed

// Aligning the address to the right with blue background and white text
$this->Cell(60, 10,"Address : " . $info['branch_complete_address'], 0, 1, 'R'); // true for fill
$this->Cell(120); // Adjusted width
$this->Cell(60, 5,   $info['branch_email'], 0, 1, 'R'); // true for fill
$this->Cell(120); // Adjusted width
$this->Cell(60, 10, "Phone : " . $info['branch_phone_number'], 0, 1, 'R'); // true for fill

// Reset background and text colors to default
$this->SetFillColor(255, 255, 255); // Reset to white background
$this->SetTextColor(0, 0, 0); // Reset to black text


    // Display INVOICE text
    $this->SetY(10);
    $this->SetX(110);
    $this->SetFont('Arial', 'B', 18);
    $this->SetTextColor(255, 0, 0);
    $this->Cell(-5, 75, "INVOICE", 0, 1, 'C');

    // Display Horizontal line
    $this->Line(0, 52, 210, 52);
}

  function setInfo($info)
    {
    $this->info = $info;
    }

  function body($info, $products_info)
    {
    $this->setInfo($info);

   
    // Billing Details
    $this->SetY(55);
    $this->SetX(10);
    $this->SetFont('Arial', 'B', 12);
    $this->SetFillColor(0, 176, 241); // Set background color
    $this->SetTextColor(255, 255, 255); // Set text color to white
    $this->Cell(50, 10, "Bill To: ", 0, 1, 'C', true);
    $this->SetFont('Arial', '', 12);
    $this->SetTextColor(0, 0, 0); // Reset text color to black
    $this->Cell(50, 7, $info["customer"], 0, 1);
    $this->Cell(50, 7, $info["address"], 0, 1);

    // Display Invoice no
    $this->SetY(55);
    $this->SetX(-60);
    $this->SetFont('Arial', 'B', 12);
    $this->SetFillColor(0, 176, 241); // Set background color to blue
    $this->SetTextColor(255, 255, 255); // Set text color to white
    $this->Cell(50, 7, "Invoice No : " . $info["invoice_no"], 0, 1, 'L', true);

    $this->SetY(63); // Adjust the Y position
    $this->SetX(-60); // Adjust the X position
    $this->SetTextColor(0, 0, 0); // Set text color to black
    $this->Cell(50, 7, "Invoice Date : " . $info["invoice_date"], 0, 1, 'L');

    // Display Due date
    $this->SetY(70); // Adjust the Y position
    $this->SetX(-60); // Adjust the X position
    $this->Cell(50, 7, "Due Date : " . $info["due_date"], 0, 1, 'L');

    // Display Table headings
    $this->SetY(95);
    $this->SetX(10);
    $this->SetFont('Arial', 'B', 12);
    $this->SetFillColor(0, 176, 241); // Set background color
    $this->SetTextColor(255, 255, 255); // Set text color to white
    $this->Cell(80, 9, "DESCRIPTION", 1, 0, 'C', true);
    $this->Cell(40, 9, "COST", 1, 0, "C", true);
    $this->Cell(30, 9, "QTY", 1, 0, "C", true);
    $this->Cell(40, 9, "TOTAL PRICE", 1, 1, "C", true);
    $this->SetFont('Arial', '', 12);
    $this->SetTextColor(0, 0, 0); // Reset text color to black

    // Display table product rows
    foreach ($products_info as $row)
      {
      $this->Cell(80, 9, $row["name"], "LR", 0);
      $this->Cell(40, 9, $row["cost"], "R", 0, "R");
      $this->Cell(30, 9, $row["qty"], "R", 0, "C");
      $this->Cell(40, 9, $row["totalprice"], "R", 1, "R");
      }

    // Display table empty rows
    for ($i = 0; $i < 12 - count($products_info); $i++)
      {
      $this->Cell(80, 9, "", "LR", 0);
      $this->Cell(40, 9, "", "R", 0, "R");
      $this->Cell(30, 9, "", "R", 0, "C");
      $this->Cell(40, 9, "", "R", 1, "R");
      }

    // Display SUB TOTAL row
    $this->SetFont('Arial', 'B', 12);
    $this->SetFillColor(0, 176, 241); // Set background color
    $this->SetTextColor(255, 255, 255); // Set text color to white

    // Display SUB TOTAL row
    $this->Cell(150, 9, "SUB TOTAL", 1, 0, "R", true);
    $this->Cell(40, 9, $info["sub_total"], 1, 1, "R", true);

    // Display DISCOUNT row
    $this->Cell(150, 9, "DISCOUNT", 1, 0, "R", true);
    $this->Cell(40, 9, $info["discount_rate"] . "%", 1, 1, "R", true);

    // Display GST row
    $this->Cell(150, 9, "GST", 1, 0, "R", true);
    $this->Cell(40, 9, $info["tax_rate"] . "%", 1, 1, "R", true);

    // Display GRAND TOTAL row
    $this->Cell(150, 9, "GRAND TOTAL", 1, 0, "R", true);
    $this->Cell(40, 9, $info["total_amt"], 1, 1, "R", true);
    }
  function Footer()
    {
    $info = $this->info; // Fetching the info property

    // Set footer position
    $this->SetY(-40);

    // Set text color to black
    $this->SetTextColor(0, 0, 0);
    // Set font and add the footer text
    $this->SetFont('Arial', 'B', 12);
    $this->Cell(0, 10, "for EIRMON SOLUTIONS", 0, 1, "R");
    $this->Ln(5);
    $this->SetFont('Arial', '', 12);
    $this->Cell(0, 10, "Authorized Signature", 0, 1, "R");

    // Table Content - Bank details
    $tableData = [
      ["Bank Account Name", $info['branch_bank_account_name']],
      ["Bank Code", $info['branch_bank_code']],
      ["Bank Account No.", $info['branch_bank_account_no']],
    ];

    // Set font for headings
    $this->SetFont('Arial', 'B', 10);
    // Set text color to white
    $this->SetTextColor(255, 255, 255);
    // Set background color to red
    $this->SetFillColor(255, 0, 0);

    // Calculate starting X position for the table
    $startX = 10;
    $startY = $this->GetY() - 30; // Adjust Y position based on required spacing

    // Define column widths
    $columnWidths = [50, 50]; // Example widths for the 2 columns

    // Set the position for the table
    $this->SetXY($startX, $startY);

    // Draw the table headings
    foreach ($tableData as $row)
      {
      $this->SetX($startX);
      $this->Cell($columnWidths[0], 7, $row[0], 1, 0, 'C', true); // Bold and white text with red background
      $this->Cell($columnWidths[1], 7, $row[1], 1, 1, '', true); // Black value with white background
      }

    // Move the Y position down to avoid overlapping
    $this->SetY($startY + (count($tableData) * 7) + 10);

    // Reset text position for additional footer information
    $this->Ln(5);
    $this->SetFont('Arial', '', 10);

    $this->SetTextColor(0, 0, 0); // Set text color to black

    // Display the first part of the footer text
    $this->Cell(0, -5, "If you have any questions about this invoice, please contact", 0, 1, "C");

    // Set font to bold for contact details
    $this->SetFont('Arial', 'B', 10);
    $this->Cell(0, 20, "[Phone: +91-76969 68501, Email: info@eirmonsolutions.com]", 0, 1, "C");
    }
  }

// Create A4 Page with Portrait
$pdf = new PDF("P", "mm", "A4");
$pdf->AddPage();
$pdf->body($info, $products_info);
$pdf->Output();
?>