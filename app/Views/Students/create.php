<?php echo $this->extend('Layouts/main'); ?>

<?php echo $this->section('title'); ?>
<?php echo $title; ?>
<?php echo $this->endSection(); ?>

<?php echo $this->section('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Novo aluno</h6>
            </div>
            <div class="card-body">
                <form action="<?= route_to('students.store'); ?>" method="post">
                    <?= csrf_field(); ?>
                    <?php echo $this->include('Students/_form'); ?>
                </form>
            </div>
        </div>
    </div>
</div>
<?php echo $this->endSection(); ?>

<?php echo $this->section('js'); ?>
<script>
(function() {
    const searchInput = document.getElementById('parent_search');
    const resultBox = document.getElementById('parent_search_results');
    const parentIdInput = document.getElementById('parent_id');
    const parentLabelInput = document.getElementById('parent_label');
    let currentController;

    const renderResults = (items) => {
        resultBox.innerHTML = '';

        if (!items.length) {
            return;
        }

        items.forEach((item) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'list-group-item list-group-item-action';
            button.textContent = item.name + ' | Codigo: ' + item.code + ' | CPF: ' + item.cpf;
            button.addEventListener('click', () => {
                parentIdInput.value = item.id;
                parentLabelInput.value = item.name + ' | Codigo: ' + item.code + ' | CPF: ' + item.cpf;
                resultBox.innerHTML = '';
                searchInput.value = '';
            });

            resultBox.appendChild(button);
        });
    };

    const searchParents = async (term) => {
        if (term.length < 2) {
            resultBox.innerHTML = '';
            return;
        }

        if (currentController) {
            currentController.abort();
        }

        currentController = new AbortController();

        try {
            const response = await fetch('<?= route_to('students.searchParent'); ?>?term=' + encodeURIComponent(term), {
                signal: currentController.signal,
            });

            const data = await response.json();
            renderResults(data.items || []);
        } catch (error) {
            if (error.name !== 'AbortError') {
                resultBox.innerHTML = '';
            }
        }
    };

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            searchParents(this.value.trim());
        });
    }
})();
</script>
<?php echo $this->endSection(); ?>
