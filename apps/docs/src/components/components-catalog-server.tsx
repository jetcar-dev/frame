import {getComponentsCatalog} from '@/lib/components-catalog';
import {ComponentsCatalogView} from '@/components/components-catalog';

export async function ComponentsCatalog() {
  return <ComponentsCatalogView categories={await getComponentsCatalog()} />;
}
