
export function run($wire, $js) {
    document.getElementById('grade_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        // You can add AJAX here to fetch grade details
    });
}