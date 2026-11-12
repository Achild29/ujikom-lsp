<div>
    <flux:card class="mb-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-primary-100 dark:bg-primary-900/30 rounded-lg">
                    <flux:icon.user-group class="text-primary-600" variant="solid" />
                </div>
                <div>
                    <flux:heading size="xl" class="mb-1">Tambah Kelas</flux:heading>
                    <flux:subheading> Form untuk menambahkan data kelas</flux:subheading>
                </div>
            </div>
            <div class="flex items-center gap-6">
                <div class="text-right hidden sm:block">
                    <flux:button icon="arrow-left" variant="primary" wire:click="back">Back</flux:button>
                </div>
            </div>
        </div>
    </flux:card>

    <flux:card>
        <!-- Form untuk menambahkan data siswa -->
        <form wire:submit="save" class="space-y-6">

            <flux:input wire:model="kelas" label="Kelas" icon="user" badge="Required" placeholder="Reguler A" />

            <flux:input wire:model="kompetensi" label="Kompetensi" badge="Required" icon="academic-cap" type="text"
                placeholder="Pemrograman" />
            <flux:button type="submit" variant="primary" class="w-full">Simpan</flux:button>
        </form>
    </flux:card>


</div>