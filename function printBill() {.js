function printBill() {
    // 1. Validate there are items to print
    if (billItems.length === 0) return;
    
    // 2. Calculate all totals
    const subtotal = billItems.reduce((sum, item) => sum + item.total, 0);
    const taxAmount = (subtotal * taxRate) / 100;
    const grandTotal = subtotal + taxAmount;
    
    // 3. Create formatted receipt HTML
    const printContent = `
        <div style="font-family: monospace; max-width: 300px;">
            // Store header, bill items, totals formatted as receipt
        </div>`;
    
    // 4. Open new window and print
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`<html><body>${printContent}</body></html>`);
    printWindow.document.close();
    printWindow.print();
}
