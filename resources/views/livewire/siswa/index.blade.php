<div>
    <flux:card class="mb-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-primary-100 dark:bg-primary-900/30 rounded-lg">
                    <flux:icon.user-group class="text-primary-600" variant="solid" />
                </div>
                <div>
                    <flux:heading size="xl" class="mb-1">Data Siswa</flux:heading>
                    <flux:subheading> CRUD untuk Data Siswa <span
                            class="font-medium text-zinc-800 dark:text-zinc-200">{{ auth()->user()->name ?? 'Guest' }}</span>
                    </flux:subheading>
                </div>
            </div>
            <div class="flex items-center gap-6">
                <div class="text-right hidden sm:block">
                    <flux:button icon="plus" variant="primary" wire:click="create">Tambah Siswa</flux:button>
                </div>
            </div>
        </div>
    </flux:card>

    <flux:card>
        {{-- Table Siswa --}}
        <flux:table>
            <flux:table.columns>
                <flux:table.row>
                    <flux:table.column>No</flux:table.column>
                    <flux:table.column>Nama</flux:table.column>
                    <flux:table.column>NISN</flux:table.column>
                    <flux:table.column>NIS</flux:table.column>
                    <flux:table.column>Kelas</flux:table.column>
                    <flux:table.column>Alamat</flux:table.column>
                    <flux:table.column>No Telepon</flux:table.column>
                    <flux:table.column>Tagihan SPP</flux:table.column>
                    <flux:table.column>Aksi</flux:table.column>
                </flux:table.row>
            </flux:table.columns>

            <flux:table.rows>
                @foreach ($this->siswa as $item)
                    <flux:table.row wire:key="siswa-{{ $item->id }}">
                        <flux:table.cell>{{ $loop->iteration }}</flux:table.cell>
                        <flux:table.cell>{{ $item->nama }}</flux:table.cell>
                        <flux:table.cell>{{ $item->nisn }}</flux:table.cell>
                        <flux:table.cell>{{ $item->nis }}</flux:table.cell>
                        <flux:table.cell>{{ $item->kelas_name }}</flux:table.cell>
                        <flux:table.cell>{{ $item->alamat }}</flux:table.cell>
                        <flux:table.cell>{{ $item->no_telp }}</flux:table.cell>
                        <flux:table.cell>{{ Number::currency($item->id_spp, in: 'IDR', locale: 'id', precision: 0) }}
                        </flux:table.cell>
                        <flux:table.cell class="space-x-2">
                            <div class="flex items-center gap-2">
                                <div class="flex items-center gap-2">
                                    <flux:button wire:key="edit-siswa-{{ $item->nisn }}" variant="primary" icon="pencil"
                                        wire:click="edit({{ $item->nisn }})"
                                        class="text-primary-600 hover:text-primary-900 dark:hover:text-primary-500">
                                        Edit
                                    </flux:button>

                                    <flux:button wire:key="delete-siswa-{{ $item->nisn }}" variant="danger" icon="trash"
                                        wire:click="delete({{ $item->nisn }})"
                                        class="text-danger-600 hover:text-danger-900 dark:hover:text-danger-500">
                                        Delete
                                    </flux:button>
                                </div>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    </flux:card>

    <flux:modal name="edit-siswa" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Update Siswa</flux:heading>
                <flux:text class="mt-2">Make changes to your personal details.</flux:text>
            </div>
            <flux:input label="Name" wire:model="siswa_name" />
            <flux:input label="NISN" wire:model="nisn" />
            <flux:input label="NIS" wire:model="nis" />
            <flux:input label="Alamat" wire:model="alamat" />
            <flux:input label="No Telepon" wire:model="no_telp" />
            <flux:input label="Tagihan SPP" wire:model="id_spp" />
            <flux:select label="Kelas" wire:model="kelas_name">
                <option value="">Pilih Kelas</option>
                @foreach ($this->kelas as $kelas)
                    <option value="{{ $kelas->id }}">{{ $kelas->nama_kelas }}</option>
                @endforeach
            </flux:select>
            <input type="hidden" name="siswa_id" wire:model="siswa_id" />
            <div class="flex">
                <flux:spacer />
                <flux:button type="submit" variant="primary" wire:click="update">Save changes</flux:button>
            </div>
        </div>
    </flux:modal>

    <flux:modal name="delete-siswa" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Delete Siswa</flux:heading>
                <flux:text class="mt-2">Are you sure you want to delete this siswa? This action cannot be undone.
                </flux:text>
            </div>
            <input type="hidden" name="siswa_id" wire:model="siswa_id" />
            <div class="flex">
                <flux:spacer />
                <flux:button type="submit" variant="danger" wire:click="destroy">Delete</flux:button>
            </div>
        </div>
    </flux:modal>
</div>