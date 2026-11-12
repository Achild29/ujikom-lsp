<div>
    <flux:card class="mb-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-primary-100 dark:bg-primary-900/30 rounded-lg">
                    <flux:icon.user-group class="text-primary-600" variant="solid" />
                </div>
                <div>
                    <flux:heading size="xl" class="mb-1">Data Kelas</flux:heading>
                    <flux:subheading> CRUD untuk Data Kelas</flux:subheading>
                </div>
            </div>
            <div class="flex items-center gap-6">
                <div class="text-right hidden sm:block">
                    <flux:button icon="plus" variant="primary" wire:click="create">Tambah Kelas</flux:button>
                </div>
            </div>
        </div>
    </flux:card>

    <div>
        {{-- Table Data kelas --}}
        <flux:card>
            <flux:table>
                <flux:table.columns>
                    <flux:table.row>
                        <flux:table.column>No</flux:table.column>
                        <flux:table.column>Kelas</flux:table.column>
                        <flux:table.column>Kompetensi Keahlian</flux:table.column>
                        <flux:table.column>Aksi</flux:table.column>
                    </flux:table.row>
                </flux:table.columns>
                <flux:table.rows>
                    @foreach ($this->kelas as $item)
                        <flux:table.row>
                            <flux:table.cell>{{ $loop->iteration }}</flux:table.cell>
                            <flux:table.cell>{{ $item->nama_kelas }}</flux:table.cell>
                            <flux:table.cell>{{ $item->kompetensi_keahlian }}</flux:table.cell>
                            <flux:table.cell class="flex gap-2">
                                <flux:button icon="pencil" variant="primary" wire:click="edit({{ $item->id }})">Edit
                                </flux:button>
                                <flux:button icon="trash" variant="danger" wire:click="delete({{ $item->id }})">Hapus
                                </flux:button>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>

    </div>

    <flux:modal name="edit-kelas" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Update Kelas</flux:heading>
                <flux:text class="mt-2">Make changes to your personal details.</flux:text>
            </div>
            <flux:input label="Name" wire:model="kelas_name" />
            <flux:input label="Kompetensi Keahlian" wire:model="kompetensi" />
            <input type="hidden" name="kelas_id" wire:model="kelas_id" />
            <div class="flex">
                <flux:spacer />
                <flux:button type="submit" variant="primary" wire:click="update">Save changes</flux:button>
            </div>
        </div>
    </flux:modal>

    <flux:modal name="delete-kelas" class="min-w-[22rem]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Delete kelas?</flux:heading>
                <flux:text class="mt-2">
                    You're about to delete this kelas.<br>
                    This action cannot be reversed.
                </flux:text>
            </div>
            <div class="flex gap-2">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">Cancel</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="danger" wire:click="destroy">Delete kelas</flux:button>
            </div>
        </div>
    </flux:modal>
</div>